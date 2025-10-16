<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('activity_type'); // login, register, booking_create, booking_approve, etc
            $table->string('description'); // Deskripsi aktivitas
            $table->json('details')->nullable(); // Detail tambahan dalam format JSON
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->foreignId('related_booking_id')->nullable()->constrained('bookings')->onDelete('set null');
            $table->foreignId('related_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('related_ruang_id')->nullable()->constrained('ruangs')->onDelete('set null');
            $table->foreignId('related_gedung_id')->nullable()->constrained('gedungs')->onDelete('set null');
            $table->timestamps();
            
            // Index untuk performa
            $table->index(['activity_type', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
