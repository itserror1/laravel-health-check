<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HealthCheckController extends Controller
{
    public function check()
    {
        $services = [
            'Service 1' => 'https://httpbin.org/status/200', // Always UP
            'Service 2' => 'https://httpbin.org/status/200', // Always UP
            'Service 3' => 'https://httpbin.org/status/500', // Always DOWN
        ];

        $status = [];

        foreach ($services as $name => $url) {
            try {
                $response = Http::timeout(3)->get($url);

                if ($response->successful()) {
                    $status[$name] = 'UP';
                } else {
                    $status[$name] = 'DOWN';
                }
            } catch (\Exception $e) {
                $status[$name] = 'DOWN';
            }
        }

        return view('health', [
            'status' => $status,
            'checked_at' => now()->toDateTimeString(),
        ]);
    }
}
