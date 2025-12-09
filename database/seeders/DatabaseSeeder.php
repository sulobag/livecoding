<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $total = 1000000;
        $chunkSize = 2000;
        $year = mt_rand(1950, 2026);
        $maunth = mt_rand(1, 12);
        $day = mt_rand(1, 28);
        $now = $year . '-' . $maunth . '-' . $day." 00:00:00";
        //$now  = now()->format('Y-m-d H:i:s');
        for ($i = 0; $i < $total; $i += $chunkSize) {
            $users = [];
            for ($j = 0; $j < $chunkSize && ($i + $j) < $total; $j++) {
                $index = $i + $j + 1;
                $index2 = mt_rand(1, 10000000);
                $users[] = [
                    'name' => "User {$index}",
                    'username' => "user{$index}{$index2}",
                    'email' => "user{$index}{$index2}@example.com",
                    'birth_date' => $now,
                    'password' => 'password',
                    'created_at' => "2025-09-09 00:00:00",
                    'updated_at' => "2025-09-09 00:00:00",
                ];
            }
            DB::table('users')->insert($users);
        }
    }
}
