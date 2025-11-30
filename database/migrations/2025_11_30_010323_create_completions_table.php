<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('completions', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel habits
            $table->foreignId('habit_id')->constrained()->onDelete('cascade');
            $table->date('completed_date'); // Tanggal penyelesaian
            $table->timestamps();

            // Mencegah entri ganda (satu kebiasaan hanya bisa selesai sekali per hari)
            $table->unique(['habit_id', 'completed_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('completions');
    }
};
