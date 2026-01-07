<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    private $api;

    public function __construct()
    {
        $this->api = 'http://127.0.0.1:8000/api';
    }

    public function landing()
    {
        $info = Http::get($this->api . '/test')->json();

        return view('welcome', compact('info'));
    }

    public function kasirDashboard()
    {
        $info = Http::get($this->api . '/test')->json();

        return view('kasir.dashboard', compact('info'));
    }

    public function adminDashboard()
    {
        $info = Http::get($this->api . '/test')->json();

        return view('admin.dashboard', compact('info'));
    }
}
