<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// 1. Pastikan class ini mewarisi "Controller"
class HomeController extends Controller 
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // 2. Sekarang perintah ini baru bisa jalan
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Sesuaikan view ini dengan file yang kamu punya (misal: home, dashboard, atau welcome)
        return view('home'); 
    }
}