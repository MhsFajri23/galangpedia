<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan kartu profil: hero yang ditampilkan di leaderboard pemain.
 * Tanpa foreign key (alasan sama dengan tabel fitur komunitas sebelumnya).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_profiles')) {
            Schema::create('user_profiles', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('user_id')->unique();
                $t->unsignedBigInteger('featured_hero_id')->nullable();   // harus salah satu hero favorit user
                $t->string('tagline', 60)->nullable();
                $t->boolean('is_public')->default(true);                  // tampil di leaderboard pemain?
                $t->timestamps();
                $t->index('featured_hero_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
