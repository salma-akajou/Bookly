<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("database/seeders/data/borrowings.csv"), "r");
        
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Borrowing::create([
                    "user_id" => $data[0],
                    "book_id" => $data[1],
                    "borrowed_at" => $data[2] ?: null,
                    "returned_at" => $data[3] ?: null,
                    "status" => $data[4],
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
