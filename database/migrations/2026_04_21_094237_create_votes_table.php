<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('contestant_id')->constrained()->onDelete('cascade');
            $table->date('vote_date'); // Satu vote per hari per user
            $table->string('ip_address')->nullable();
            $table->timestamps();

            // Satu user hanya bisa voting satu kali per hari
            $table->unique(['user_id', 'vote_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
