<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus gambar

class FilmController extends Controller
{
    public function index() {
        $films = Film::all();
        return view('admin.films.index', compact('films'));
    }

    public function create() {
        return view('admin.films.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'genre' => 'required',
            'duration_minutes' => 'required|integer', // Pastikan nama kolom DB sesuai
            'poster_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $path = $request->file('poster_image')->store('posters', 'public');

        Film::create([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'duration_minutes' => $request->duration_minutes, // Pastikan sesuai kolom DB (misal: 'duration')
            'poster_image' => $path, // Pastikan sesuai kolom DB (misal: 'poster')
        ]);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $film = Film::findOrFail($id);
        return view('admin.films.edit', compact('film'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'genre' => 'required',
            'duration_minutes' => 'required|integer',
            'poster_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable: tidak wajib upload ulang
        ]);

        $film = Film::findOrFail($id);
        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'duration_minutes' => $request->duration_minutes,
        ];

        // Cek jika ada upload gambar baru
        if ($request->hasFile('poster_image')) {
            // Hapus gambar lama jika ada
            if ($film->poster_image && Storage::disk('public')->exists($film->poster_image)) {
                Storage::disk('public')->delete($film->poster_image);
            }
            
            // Simpan gambar baru
            $path = $request->file('poster_image')->store('posters', 'public');
            $data['poster_image'] = $path;
        }

        $film->update($data);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $film = Film::findOrFail($id);

        // Hapus file gambar dari storage sebelum hapus data DB
        if ($film->poster_image && Storage::disk('public')->exists($film->poster_image)) {
            Storage::disk('public')->delete($film->poster_image);
        }

        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil dihapus');
    }
}