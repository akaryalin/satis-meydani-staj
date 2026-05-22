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
        Schema::create('category_features', function (Blueprint $table) {
            $table->id();
            // Hangi kategoriye ait? (Kategori silinirse özellikleri de silinsin: cascade)
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); 
            
            $table->string('name'); // Sorunun Adı (Örn: Vites Tipi, Metrekare)
            $table->string('type'); // Sorunun Tipi (Örn: select, number, text)
            $table->json('options')->nullable(); // Eğer "select" ise seçenekler (Manuel, Otomatik) burada tutulacak
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_features');
    }
};
