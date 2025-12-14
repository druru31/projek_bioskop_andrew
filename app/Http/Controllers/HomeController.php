<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {
    $films = Film::all();
    return view('welcome', compact('films'));
}

public function show($id) {
    $film = Film::with('schedules.studio')->findOrFail($id);
    return view('film_detail', compact('film'));
}
}
