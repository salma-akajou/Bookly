<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("database/seeders/data/users.csv"), "r");
        
        $firstline = true;
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                $user = User::create([
                    "name" => $data[0],
                    "email" => $data[1],
                    "password" => Hash::make($data[2]),
                ]);
                $user->assignRole('user');
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
