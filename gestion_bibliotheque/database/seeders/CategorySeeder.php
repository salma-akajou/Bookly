<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("database/seeders/data/categories.csv"), "r");
        
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                Category::create([
                    "name" => $data[0],
                    "slug" => $data[1],
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
