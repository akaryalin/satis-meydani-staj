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
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            
            // Hangi kullanıcı beğendi? (Kullanıcı silinirse favorisi de silinsin: cascade)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Hangi ilanı beğendi? (İlan silinirse favorilerden de düşsün: cascade)
            $table->foreignId('listing_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();

            // Bir kullanıcı aynı ilanı iki kere favorileyemesin diye ufak bir güvenlik kilidi:
            $table->unique(['user_id', 'listing_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
