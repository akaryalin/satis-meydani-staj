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
        Schema::create('ilans', function (Blueprint $table) {
        $table->id();
        $table->string('baslik');          // İlan başlığı
        $table->text('aciklama');          // Detaylı açıklama
        $table->decimal('fiyat', 10, 2);   // Fiyat (Örn: 1500.50)
        $table->string('kategori')->nullable(); // Kategori (Şimdilik basit tutalım)
        $table->string('resim')->nullable();    // Ürün resmi
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // İlanı kim ekledi?
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ilans');
    }
};
