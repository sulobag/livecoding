<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $total = 100;
        $chunkSize = 10;
        $now  = now()->format('Y-m-d H:i:s');
        for ($i = 0; $i < $total; $i += $chunkSize) {
            $users = [];
            for ($j = 0; $j < $chunkSize && ($i + $j) < $total; $j++) {
                $index = $i + $j + 1;
                $users[] = [
                    'name' => "User {$index}",
                    'username' => "user{$index}",
                    'email' => "user{$index}@example.com",
                    'birth_date' => now()->subYears(rand(18, 65))->format('Y-m-d'),
                    'password' => Hash::make('password'),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('users')->insert($users);
        }
    }
}
