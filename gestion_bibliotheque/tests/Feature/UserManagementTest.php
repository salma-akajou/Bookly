<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $reader;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user (seeded/setup similarly)
        $this->admin = User::factory()->create([
            'email' => 'youssef.elamrani@gmail.com'
        ]);

        // Create standard readers
        $this->reader = User::factory()->create([
            'name' => 'Fatima Zahra Benali',
            'email' => 'fatimazahra.benali@gmail.com'
        ]);
    }

    /** @test */
    public function guest_cannot_access_users_management()
    {
        $response = $this->get(route('admin.users.index'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_can_view_users_index()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Fatima Zahra Benali');
    }

    /** @test */
    public function admin_can_search_users()
    {
        $otherReader = User::factory()->create([
            'name' => 'Omar Alaoui',
            'email' => 'omar.alaoui@gmail.com'
        ]);

        // Search for 'Fatima'
        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['search' => 'Fatima']));
        $response->assertStatus(200);
        $response->assertSee('Fatima Zahra Benali');
        $response->assertDontSee('Omar Alaoui');

        // Search for 'omar'
        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['search' => 'omar']));
        $response->assertStatus(200);
        $response->assertSee('Omar Alaoui');
        $response->assertDontSee('Fatima Zahra Benali');
    }

    /** @test */
    public function admin_can_view_user_borrowings_history()
    {
        $category = \App\Models\Category::create(['name' => 'Fiction', 'slug' => 'fiction']);
        $book = Book::create([
            'title' => 'Les Misérables',
            'author' => 'Victor Hugo',
            'category_id' => $category->id,
            'total_copies' => 5,
            'available_copies' => 5
        ]);
        
        $borrowing = Borrowing::create([
            'user_id' => $this->reader->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'status' => 'approved'
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.borrowings', $this->reader));
            
        $response->assertStatus(200);
        $response->assertSee('Les Misérables');
        $response->assertSee('En cours');
    }

    /** @test */
    public function admin_can_delete_user_without_active_borrowings()
    {
        $userToDelete = User::factory()->create();

        $category = \App\Models\Category::create(['name' => 'Fiction', 'slug' => 'fiction']);
        $book = Book::create([
            'title' => 'Test Book',
            'author' => 'Author',
            'category_id' => $category->id,
            'total_copies' => 5,
            'available_copies' => 5
        ]);

        Borrowing::create([
            'user_id' => $userToDelete->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(15),
            'returned_at' => now(),
            'status' => 'returned'
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $userToDelete));

        $response->assertRedirect();
        $response->assertSessionHas('success', "L'utilisateur a été supprimé avec succès.");
        $this->assertDatabaseMissing('users', ['id' => $userToDelete->id]);
    }

    /** @test */
    public function admin_cannot_delete_user_with_active_borrowings()
    {
        $userToDelete = User::factory()->create();
        $category = \App\Models\Category::create(['name' => 'Fiction', 'slug' => 'fiction']);
        $book = Book::create([
            'title' => 'Test Book',
            'author' => 'Author',
            'category_id' => $category->id,
            'total_copies' => 5,
            'available_copies' => 5
        ]);
        
        // Active borrowing
        Borrowing::create([
            'user_id' => $userToDelete->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'status' => 'approved'
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $userToDelete));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $userToDelete->id]);
    }
}
