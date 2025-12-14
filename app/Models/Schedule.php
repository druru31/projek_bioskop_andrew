<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi ke Film (Jadwal ini milik Film apa?)
    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    // Relasi ke Studio (Jadwal ini main di Studio mana?)
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    protected $casts = [
        'show_time' => 'datetime',
        'date' => 'date',
    ];
}