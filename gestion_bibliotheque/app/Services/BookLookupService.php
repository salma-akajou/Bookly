<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BookLookupService
{
    /**
     * Query multiple book APIs to search for a book by ISBN.
     *
     * @param string $isbn
     * @return array|null
     */
    public function lookupByIsbn(string $isbn): ?array
    {
        // Normalize the ISBN (remove dashes, spaces, keep digits and X)
        $cleanIsbn = preg_replace('/[^0-9xX]/', '', $isbn);

        if (strlen($cleanIsbn) !== 10 && strlen($cleanIsbn) !== 13) {
            return null;
        }

        // 1. Try Google Books API first
        $googleResult = $this->lookupFromGoogleBooks($cleanIsbn);
        if ($googleResult) {
            return $googleResult;
        }

        // 2. Fallback to Open Library API if Google Books fails (e.g. Rate Limit Exceeded)
        Log::info("Google Books lookup failed for ISBN {$cleanIsbn}. Trying Open Library as fallback.");
        return $this->lookupFromOpenLibrary($cleanIsbn);
    }

    /**
     * Query Google Books API.
     */
    private function lookupFromGoogleBooks(string $cleanIsbn): ?array
    {
        try {
            $apiKey = config('services.google_books.key') ?: env('GOOGLE_BOOKS_API_KEY');
            $params = [
                'q' => "isbn:{$cleanIsbn}",
            ];
            if ($apiKey) {
                $params['key'] = $apiKey;
            }

            $response = Http::withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                ])
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ]
                ])
                ->timeout(15)
                ->get("https://www.googleapis.com/books/v1/volumes", $params);

            if ($response->failed()) {
                Log::warning("Google Books API request failed for ISBN: {$cleanIsbn}", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();

            if (empty($data['items']) || $data['totalItems'] === 0) {
                return null;
            }

            $volumeInfo = $data['items'][0]['volumeInfo'] ?? null;
            if (!$volumeInfo) {
                return null;
            }

            // Extract details
            $title = $volumeInfo['title'] ?? '';
            
            $authorsArray = $volumeInfo['authors'] ?? [];
            $author = is_array($authorsArray) ? implode(', ', $authorsArray) : '';

            $description = $volumeInfo['description'] ?? '';

            // Extract published year
            $publishedYear = null;
            $publishedDate = $volumeInfo['publishedDate'] ?? null;
            if ($publishedDate) {
                $yearMatch = [];
                if (preg_match('/^(\d{4})/', $publishedDate, $yearMatch)) {
                    $publishedYear = (int) $yearMatch[1];
                }
            }

            // Extract cover image
            $coverUrl = null;
            $imageLinks = $volumeInfo['imageLinks'] ?? null;
            if ($imageLinks) {
                $coverUrl = $imageLinks['thumbnail'] ?? $imageLinks['smallThumbnail'] ?? null;
                if ($coverUrl) {
                    $coverUrl = str_replace('http://', 'https://', $coverUrl);
                }
            }

            // Extract genres
            $genres = $volumeInfo['categories'] ?? [];

            $categoryId = $this->mapGenresToCategoryId($genres);

            return [
                'success' => true,
                'title' => $title,
                'author' => $author,
                'published_year' => $publishedYear,
                'description' => $description,
                'cover_url' => $coverUrl,
                'genres' => $genres,
                'category_id' => $categoryId,
            ];

        } catch (\Exception $e) {
            Log::error("Error during Google Books lookup: " . $e->getMessage(), [
                'isbn' => $cleanIsbn,
                'exception' => $e
            ]);
            return null;
        }
    }

    /**
     * Query Open Library API.
     */
    private function lookupFromOpenLibrary(string $cleanIsbn): ?array
    {
        try {
            // A. Fetch main info using jscmd=data (much more reliable for authors/subjects)
            $url = "https://openlibrary.org/api/books";
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                ])
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ]
                ])
                ->timeout(10)
                ->get($url, [
                    'bibkeys' => "ISBN:{$cleanIsbn}",
                    'format' => 'json',
                    'jscmd' => 'data'
                ]);

            if ($response->failed()) {
                Log::warning("Open Library API request failed (jscmd=data) for ISBN: {$cleanIsbn}");
                return null;
            }

            $data = $response->json();
            $key = "ISBN:{$cleanIsbn}";

            if (empty($data[$key])) {
                return null;
            }

            $bookData = $data[$key];
            $title = $bookData['title'] ?? '';

            // Parse authors
            $authorsArray = $bookData['authors'] ?? [];
            $authorsList = [];
            foreach ($authorsArray as $authorItem) {
                if (!empty($authorItem['name'])) {
                    $authorsList[] = $authorItem['name'];
                }
            }
            $author = implode(', ', $authorsList);

            // Extract published year
            $publishedYear = null;
            $publishDate = $bookData['publish_date'] ?? null;
            if ($publishDate) {
                $yearMatch = [];
                if (preg_match('/(\d{4})/', $publishDate, $yearMatch)) {
                    $publishedYear = (int)$yearMatch[1];
                }
            }

            // Extract cover image
            $coverUrl = null;
            if (isset($bookData['cover']['large'])) {
                $coverUrl = $bookData['cover']['large'];
            } elseif (isset($bookData['cover']['medium'])) {
                $coverUrl = $bookData['cover']['medium'];
            } elseif (isset($bookData['cover']['small'])) {
                $coverUrl = $bookData['cover']['small'];
            } elseif (!empty($bookData['thumbnail_url'])) {
                $coverUrl = str_replace('-S.jpg', '-L.jpg', $bookData['thumbnail_url']);
            }
            if ($coverUrl) {
                $coverUrl = str_replace('http://', 'https://', $coverUrl);
            }

            // Extract genres (subjects)
            $genres = [];
            $subjects = $bookData['subjects'] ?? [];
            foreach ($subjects as $subject) {
                if (is_array($subject) && !empty($subject['name'])) {
                    $genres[] = $subject['name'];
                } elseif (is_string($subject)) {
                    $genres[] = $subject;
                }
            }

            // B. Fetch description with a short timeout from jscmd=details / works
            $description = '';
            try {
                $detailsResponse = Http::withoutVerifying()
                    ->withHeaders([
                        'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                    ])
                    ->withOptions([
                        'curl' => [
                            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        ]
                    ])
                    ->timeout(5)
                    ->get($url, [
                        'bibkeys' => "ISBN:{$cleanIsbn}",
                        'format' => 'json',
                        'jscmd' => 'details'
                    ]);

                if ($detailsResponse->successful()) {
                    $detailsData = $detailsResponse->json();
                    $detailsBookData = $detailsData[$key] ?? [];
                    $details = $detailsBookData['details'] ?? [];
                    $works = $details['works'] ?? [];

                    if (!empty($works[0]['key'])) {
                        $workKey = $works[0]['key'];
                        $workResponse = Http::withoutVerifying()
                            ->withHeaders([
                                'User-Agent' => 'BooklyApp/1.0 (contact@bookly.com)',
                            ])
                            ->withOptions([
                                'curl' => [
                                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                                ]
                            ])
                            ->timeout(5)
                            ->get("https://openlibrary.org{$workKey}.json");

                        if ($workResponse->successful()) {
                            $workData = $workResponse->json();
                            if (isset($workData['description'])) {
                                if (is_array($workData['description'])) {
                                    $description = $workData['description']['value'] ?? '';
                                } else {
                                    $description = $workData['description'];
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Failed to fetch book description for ISBN: {$cleanIsbn} - " . $e->getMessage());
            }

            // Fallback to subjects/notes if real description was not found
            if (empty($description)) {
                if (!empty($bookData['excerpts'][0]['text'])) {
                    $description = $bookData['excerpts'][0]['text'];
                } elseif (!empty($genres)) {
                    $description = "Sujets : " . implode(', ', array_slice($genres, 0, 5));
                }
            }

            $categoryId = $this->mapGenresToCategoryId($genres);

            return [
                'success' => true,
                'title' => $title,
                'author' => $author,
                'published_year' => $publishedYear,
                'description' => $description,
                'cover_url' => $coverUrl,
                'genres' => $genres,
                'category_id' => $categoryId,
            ];

        } catch (\Exception $e) {
            Log::error("Error during Open Library lookup: " . $e->getMessage(), [
                'isbn' => $cleanIsbn,
                'exception' => $e
            ]);
            return null;
        }
    }

    /**
     * Map genres to a database category ID.
     *
     * @param array $genres
     * @return int|null
     */
    private function mapGenresToCategoryId(array $genres): ?int
    {
        if (empty($genres)) {
            return null;
        }

        $mapping = [
            'science-fiction' => ['science fiction', 'science-fiction', 'sci-fi', 'sf'],
            'fantasy' => ['fantasy', 'fantastique', 'heroic fantasy'],
            'mystery' => ['mystery', 'mystère', 'detective', 'policier', 'enquête', 'crime', 'murder'],
            'biography' => ['biography', 'autobiography', 'biographie', 'autobiographie', 'mémoires', 'memoir', 'ex-convicts', 'convicts'],
            'history' => ['history', 'histoire', 'historique', 'revolution', 'politics', 'government'],
            'self-help' => ['self-help', 'personal growth', 'développement personnel', 'psychologie', 'self help', 'inspiration', 'motivation'],
            'romance' => ['romance', 'amour', 'sentimentale', 'love'],
            'thriller' => ['thriller', 'suspense', 'angoisse', 'spy'],
            'horror' => ['horror', 'horreur', 'épouvante', 'ghost', 'vampire'],
            'poetry' => ['poetry', 'poésie', 'poème', 'poèmes'],
            'classic' => ['classic', 'classique', 'classic literature', 'littérature classique', 'classics'],
            'children' => ['children', 'juvenile', 'jeunesse', 'enfant', 'adolescent', 'young adult', 'orphans', 'readers'],
            'comics' => ['comics', 'comic', 'bande dessinée', 'bd', 'manga', 'graphic novel'],
            'philosophy' => ['philosophy', 'philosophie', 'philosophe'],
            'fiction' => ['fiction', 'roman', 'littérature', 'novel', 'literature'],
        ];

        try {
            $categories = \App\Models\Category::all();
        } catch (\Exception $e) {
            Log::warning("Failed to fetch categories during ISBN lookup mapping: " . $e->getMessage());
            return null;
        }

        // 1. Search by keyword map
        foreach ($mapping as $slug => $keywords) {
            foreach ($genres as $genre) {
                $genreLower = mb_strtolower($genre);
                foreach ($keywords as $keyword) {
                    if (str_contains($genreLower, $keyword)) {
                        $matchedCategory = $categories->firstWhere('slug', $slug);
                        if ($matchedCategory) {
                            return $matchedCategory->id;
                        }
                    }
                }
            }
        }

        // 2. Direct name substring matching
        foreach ($genres as $genre) {
            $genreLower = mb_strtolower($genre);
            foreach ($categories as $category) {
                $categoryNameLower = mb_strtolower($category->name);
                if (str_contains($genreLower, $categoryNameLower) || str_contains($categoryNameLower, $genreLower)) {
                    return $category->id;
                }
            }
        }

        return null;
    }
}
