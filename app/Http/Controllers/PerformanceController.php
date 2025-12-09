<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //init_set('memory_limit', '2G');
        //init_set('max_execution_time', 300); // 5 minutes
        $start = microtime(true);
        $rows = DB::connection()->getPdo()->query('SELECT id, username, email, birth_date FROM users')->fetchAll();
        $today = new \DateTime();
        $sumAges = 0;
        $count = 0;
        $users = [];

        foreach ($rows as $row) {
            $users[$row['id']] = $row;
            $age = $today->diff(new \DateTime($row['birth_date']))->y;
            $sumAges += $age;
            $count++;
        }
        $averageAge = $count > 0 ? $sumAges / $count : 0;
        echo "Ortalama Yaş: ".round($averageAge, 2)."<br/>";
        $end = microtime(true);

        $randomId = [];
        for ($i = 0; $i < 50; $i++) {
            $randomId[] = mt_rand(1, 1000000);
        }

        $in = implode(',', $randomId);
        $randomusers = DB::connection()->getPdo()->query("SELECT id, username FROM users WHERE id IN ({$in})")->fetchAll();

        echo "Rastgele Seçilen Kullanıcılar:<br/><br/>";
        foreach ($randomusers as $user) {
            echo "ID: {$user['id']}, Kullanıcı Adı: {$user['username']}<br/>";
        }
        echo "Toplam Süre: ".round($end - $start, 2)." saniye<br/>";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
