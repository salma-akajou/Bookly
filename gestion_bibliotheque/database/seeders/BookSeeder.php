<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure storage directory exists
        if (!\Storage::disk('public')->exists('')) {
            \Storage::disk('public')->makeDirectory('');
        }

        // Copy cover files from database/seeders/data/covers to storage/app/public
        $sourcePath = base_path('database/seeders/data/covers');
        if (is_dir($sourcePath)) {
            $files = scandir($sourcePath);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $sourceFile = $sourcePath . '/' . $file;
                    $destFile = storage_path('app/public/' . $file);
                    copy($sourceFile, $destFile);
                }
            }
        }

        $csvFile = fopen(base_path("database/seeders/data/books.csv"), "r");
        
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Book::create([
                    "title" => $data[0],
                    "author" => $data[1],
                    "description" => $data[2],
                    "cover_image" => $data[3],
                    "published_year" => $data[4],
                    "total_copies" => $data[5],
                    "available_copies" => $data[6],
                    "category_id" => $data[7],
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
