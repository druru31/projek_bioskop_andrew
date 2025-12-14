<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Booking extends Model
{
    use HasFactory;
    use HasUuids;

    protected $guarded = ['id'];

    // Relasi: Booking milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Booking milik satu Jadwal (Schedule)
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}