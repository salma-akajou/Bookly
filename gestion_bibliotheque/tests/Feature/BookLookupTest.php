<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_lookup_isbn(): void
    {
        $response = $this->getJson('/admin/books/lookup/9782070415793');
        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_lookup_isbn_successfully(): void
    {
        $user = $this->createAdmin([
            'email_verified_at' => now(),
        ]);

        Http::fake([
            'https://www.googleapis.com/*' => Http::response([
                'kind' => 'books#volumes',
                'totalItems' => 1,
                'items' => [
                    [
                        'volumeInfo' => [
                            'title' => "L'Étranger",
                            'authors' => ['Albert Camus'],
                            'publishedDate' => '1942-06-15',
                            'description' => 'Un roman classique de la littérature française.',
                            'imageLinks' => [
                                'thumbnail' => 'http://books.google.com/books/cover.jpg'
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson('/admin/books/lookup/9782070415793');

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'title' => "L'Étranger",
            'author' => 'Albert Camus',
            'published_year' => 1942,
            'description' => 'Un roman classique de la littérature française.',
            'cover_url' => 'https://books.google.com/books/cover.jpg',
        ]);
    }

    public function test_lookup_returns_404_if_not_found(): void
    {
        $user = $this->createAdmin([
            'email_verified_at' => now(),
        ]);

        Http::fake([
            'https://www.googleapis.com/*' => Http::response([
                'kind' => 'books#volumes',
                'totalItems' => 0,
                'items' => []
            ], 200),
            'https://openlibrary.org/*' => Http::response([], 200)
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson('/admin/books/lookup/9780000000000');

        $response->assertNotFound();
    }

    public function test_book_store_downloads_cover_image_if_cover_url_is_provided(): void
    {
        Storage::fake('public');

        $user = $this->createAdmin([
            'email_verified_at' => now(),
        ]);

        $category = Category::create([
            'name' => 'Littérature',
            'slug' => 'litterature',
        ]);

        Http::fake([
            'https://books.google.com/books/cover.jpg' => Http::response('fake-image-contents', 200)
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/admin/books', [
                'title' => 'Test Book',
                'author' => 'Test Author',
                'category_id' => $category->id,
                'published_year' => 2020,
                'total_copies' => 5,
                'description' => 'Some description',
                'cover_url' => 'https://books.google.com/books/cover.jpg',
            ]);

        $response->assertRedirect('/admin/books');

        $this->assertDatabaseHas('books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'category_id' => $category->id,
        ]);

        $book = \App\Models\Book::first();
        $this->assertNotNull($book->cover_image);
        Storage::disk('public')->assertExists($book->cover_image);
        $this->assertEquals('fake-image-contents', Storage::disk('public')->get($book->cover_image));
    }
}
