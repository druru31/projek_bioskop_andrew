<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Film;
use App\Models\Studio;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index() {
        $schedules = Schedule::with(['film', 'studio'])->orderBy('start_time', 'desc')->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create() {
        $films = Film::all();
        $studios = Studio::all();
        return view('admin.schedules.create', compact('films', 'studios'));
    }

    public function store(Request $request) {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'studio_id' => 'required|exists:studios,id',
            'start_time' => 'required|date',
            'price' => 'required|numeric',
        ]);

        Schedule::create($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal tayang dibuat');
    }

    public function edit(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $films = Film::all();   // Diperlukan untuk dropdown
        $studios = Studio::all(); // Diperlukan untuk dropdown
        
        return view('admin.schedules.edit', compact('schedule', 'films', 'studios'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'studio_id' => 'required|exists:studios,id',
            'start_time' => 'required|date',
            'price' => 'required|numeric',
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal tayang berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal tayang berhasil dihapus');
    }
}