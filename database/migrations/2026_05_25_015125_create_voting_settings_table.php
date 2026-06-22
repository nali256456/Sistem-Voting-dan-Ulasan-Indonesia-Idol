<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voting_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value')->nullable();
            $table->timestamps();
        });

        // Default: voting aktif tanpa batas waktu
        DB::table('voting_settings')->insert([
            ['key' => 'voting_open',     'value' => '1',    'created_at' => now(), 'updated_at' => now()],
            ['key' => 'voting_start',    'value' => null,   'created_at' => now(), 'updated_at' => now()],
            ['key' => 'voting_end',      'value' => null,   'created_at' => now(), 'updated_at' => now()],
            ['key' => 'voting_note',     'value' => '',     'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('voting_settings');
    }
};
