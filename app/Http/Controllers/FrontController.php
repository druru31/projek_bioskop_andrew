<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Schedule;

class FrontController extends Controller
{
    public function index()
    {
        // Menampilkan semua film terbaru
        $films = Film::latest()->get();
        return view('welcome', compact('films'));
    }

    public function show($id)
    {
        // Menampilkan detail film dan jadwalnya
        $film = Film::with('schedules.studio')->findOrFail($id);
        return view('frontend.film_detail', compact('film'));
    }
}