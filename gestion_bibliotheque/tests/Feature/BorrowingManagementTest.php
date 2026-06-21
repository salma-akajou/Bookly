<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BorrowingManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $category;
    protected $book;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->category = Category::create([
            'name' => 'Fiction',
            'slug' => 'fiction',
        ]);

        $this->book = Book::create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'category_id' => $this->category->id,
            'total_copies' => 1,
            'available_copies' => 1,
        ]);
    }

    public function test_guest_cannot_access_borrowings(): void
    {
        $response = $this->get('/admin/borrowings');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_borrowings_index(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/borrowings');
        $response->assertOk();
    }

    public function test_admin_can_approve_borrowing_when_stock_is_available(): void
    {
        $borrower = User::factory()->create();
        $borrowing = Borrowing::create([
            'user_id' => $borrower->id,
            'book_id' => $this->book->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/borrowings/{$borrowing->id}/approve");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Emprunt approuvé avec succès.');

        $borrowing->refresh();
        $this->assertEquals('approved', $borrowing->status);
        $this->assertNotNull($borrowing->borrowed_at);

        $this->book->refresh();
        $this->assertEquals(0, $this->book->available_copies);
    }

    public function test_admin_cannot_approve_borrowing_when_stock_is_empty(): void
    {
        // Set copies to 0
        $this->book->update([
            'total_copies' => 0,
            'available_copies' => 0,
        ]);

        $borrower = User::factory()->create();
        $borrowing = Borrowing::create([
            'user_id' => $borrower->id,
            'book_id' => $this->book->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/borrowings/{$borrowing->id}/approve");

        $response->assertRedirect();
        $response->assertSessionHas('error'); // Asserting it has an error message about empty stock

        $borrowing->refresh();
        $this->assertEquals('pending', $borrowing->status); // Status remains pending

        $this->book->refresh();
        $this->assertEquals(0, $this->book->available_copies); // Available copies remain 0
    }

    public function test_admin_can_register_book_return(): void
    {
        $borrower = User::factory()->create();
        $borrowing = Borrowing::create([
            'user_id' => $borrower->id,
            'book_id' => $this->book->id,
            'status' => 'approved',
            'borrowed_at' => now(),
        ]);

        // When approved, availability was decremented in database
        $this->book->decrement('available_copies');

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/borrowings/{$borrowing->id}/return");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Retour enregistré avec succès.');

        $borrowing->refresh();
        $this->assertEquals('returned', $borrowing->status);
        $this->assertNotNull($borrowing->returned_at);

        $this->book->refresh();
        $this->assertEquals(1, $this->book->available_copies); // Available copies incremented back to 1
    }

    public function test_admin_can_remind_overdue_reader(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $borrower = User::factory()->create();
        $borrowing = Borrowing::create([
            'user_id' => $borrower->id,
            'book_id' => $this->book->id,
            'status' => 'approved',
            'borrowed_at' => now()->subDays(15), // overdue (15 days > 14 days)
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/borrowings/{$borrowing->id}/remind");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Rappel envoyé au lecteur avec succès.');

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OverdueReminderMail::class, function ($mail) use ($borrowing) {
            return $mail->borrowing->id === $borrowing->id;
        });
    }
}
