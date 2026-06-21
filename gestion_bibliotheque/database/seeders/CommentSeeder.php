<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("database/seeders/data/comments.csv"), "r");
        
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Comment::create([
                    "user_id" => $data[0],
                    "book_id" => $data[1],
                    "content" => $data[2],
                    "rating" => $data[3],
                    "is_approved" => $data[4],
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
