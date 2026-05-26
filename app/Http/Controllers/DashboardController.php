<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class DashboardController extends Controller
{
    public function index()
    {
        $dbStatus = 'OFFLINE';
        $redisStatus = 'OFFLINE';

        try {
            DB::connection()->getPdo();
            $dbStatus = 'ONLINE';
        } catch (\Exception $e) {
        }

        try {
            Redis::ping();
            $redisStatus = 'ONLINE';
        } catch (\Exception $e) {
        }

        return view('dashboard', [
            'dbStatus' => $dbStatus,
            'redisStatus' => $redisStatus,
            'phpVersion' => phpversion(),
            'hostname' => gethostname(),
            'serverTime' => now()->toDateTimeString(),
            'memoryUsage' => round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB',
        ]);
    }
}