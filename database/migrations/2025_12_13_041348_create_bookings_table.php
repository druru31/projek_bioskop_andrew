<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->uuid('id')->primary();
        
        // Relasi ke User & Schedule
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('schedule_id')->constrained()->onDelete('cascade');
        
        // INI YANG TADINYA HILANG:
        $table->string('seat_number'); // Contoh: "A3", "B5"
        
        // Tambahan penting lainnya
        $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('confirmed');
        $table->integer('total_price'); // Harga total bayar
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
