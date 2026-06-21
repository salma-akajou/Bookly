<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Book::with('category');

        // Simple Search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('author', 'like', "%{$searchTerm}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = \App\Models\Category::orderBy('name')->get();

        if ($request->ajax()) {
            return view('admin.books._table', compact('books'))->render();
        }

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function lookup(string $isbn, \App\Services\BookLookupService $lookupService)
    {
        $result = $lookupService->lookupByIsbn($isbn);

        if ($result) {
            return response()->json($result);
        }

        return response()->json([
            'success' => false,
            'message' => 'Livre introuvable avec cet ISBN.'
        ], 404);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'total_copies' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_url' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('books', 'public');
            $validated['cover_image'] = $path;
        } elseif ($request->filled('cover_url')) {
            try {
                $url = $request->input('cover_url');
                $contents = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders([
                        'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                    ])
                    ->withOptions([
                        'curl' => [
                            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        ]
                    ])
                    ->timeout(15)
                    ->get($url)
                    ->body();
                $filename = 'books/' . uniqid() . '.jpg';
                \Storage::disk('public')->put($filename, $contents);
                $validated['cover_image'] = $filename;
            } catch (\Exception $e) {
                \Log::error("Failed to download cover image from URL: " . $e->getMessage());
            }
        }

        unset($validated['cover_url']);

        $validated['available_copies'] = $validated['total_copies'];

        \App\Models\Book::create($validated);

        return redirect()->route('admin.books.index')->with('success', 'Livre ajouté avec succès.');
    }

    public function update(Request $request, \App\Models\Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'total_copies' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_url' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($book->cover_image && \Storage::disk('public')->exists($book->cover_image)) {
                \Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image')->store('books', 'public');
            $validated['cover_image'] = $path;
        } elseif ($request->filled('cover_url')) {
            try {
                // Delete old image if exists
                if ($book->cover_image && \Storage::disk('public')->exists($book->cover_image)) {
                    \Storage::disk('public')->delete($book->cover_image);
                }
                $url = $request->input('cover_url');
                $contents = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders([
                        'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                    ])
                    ->withOptions([
                        'curl' => [
                            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        ]
                    ])
                    ->timeout(15)
                    ->get($url)
                    ->body();
                $filename = 'books/' . uniqid() . '.jpg';
                \Storage::disk('public')->put($filename, $contents);
                $validated['cover_image'] = $filename;
            } catch (\Exception $e) {
                \Log::error("Failed to download cover image from URL: " . $e->getMessage());
            }
        }

        unset($validated['cover_url']);

        // Adjust available copies if total copies changed
        $diff = $validated['total_copies'] - $book->total_copies;
        $validated['available_copies'] = max(0, $book->available_copies + $diff);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('success', 'Livre mis à jour avec succès.');
    }

    public function destroy(\App\Models\Book $book)
    {
        if ($book->cover_image && \Storage::disk('public')->exists($book->cover_image)) {
            \Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Livre supprimé avec succès.');
    }
}
