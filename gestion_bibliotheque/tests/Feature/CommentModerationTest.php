<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Comment;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $category;
    protected $book;
    protected $commenter;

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
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'category_id' => $this->category->id,
            'total_copies' => 1,
            'available_copies' => 1,
        ]);

        $this->commenter = User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
        ]);
    }

    public function test_guest_cannot_access_comments_moderation(): void
    {
        $response = $this->get('/admin/comments');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_comments_index(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/comments');
        $response->assertOk();
        $response->assertViewIs('admin.comments.index');
    }

    public function test_admin_can_approve_comment(): void
    {
        $comment = Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Super livre !',
            'rating' => 5,
            'is_approved' => false,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post("/admin/comments/{$comment->id}/approve");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Commentaire approuvé et visible publiquement.');

        $comment->refresh();
        $this->assertTrue($comment->is_approved);
    }

    public function test_admin_can_delete_comment(): void
    {
        $comment = Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Mauvais commentaire',
            'rating' => 1,
            'is_approved' => false,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->delete("/admin/comments/{$comment->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Commentaire supprimé avec succès.');

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_comments_can_be_filtered_by_status(): void
    {
        Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Approved comment',
            'rating' => 4,
            'is_approved' => true,
        ]);

        Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Pending comment',
            'rating' => 3,
            'is_approved' => false,
        ]);

        // Test approved tab
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/comments?tab=approved');
        $response->assertSee('Approved comment');
        $response->assertDontSee('Pending comment');

        // Test pending tab
        $response = $this->actingAs($this->adminUser)
            ->get('/admin/comments?tab=pending');
        $response->assertSee('Pending comment');
        $response->assertDontSee('Approved comment');
    }

    public function test_comments_can_be_searched(): void
    {
        Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Spécifique recherche clé',
            'rating' => 5,
            'is_approved' => true,
        ]);

        Comment::create([
            'user_id' => $this->commenter->id,
            'book_id' => $this->book->id,
            'content' => 'Autre chose complètement',
            'rating' => 5,
            'is_approved' => true,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get('/admin/comments?search=recherche');
        
        $response->assertSee('Spécifique recherche clé');
        $response->assertDontSee('Autre chose complètement');
    }
}
