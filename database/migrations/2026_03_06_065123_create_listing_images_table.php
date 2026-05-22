<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listing_images', function (Blueprint $table) {
            $table->id();
            // Hangi ilana ait olduğunu tutar. İlan silinirse, resimleri de otomatik silinir (cascade).
            $table->foreignId('listing_id')->constrained()->onDelete('cascade');
            // Resmin sunucudaki yolu
            $table->string('image_path');
            // Bu resim "Kapak Resmi" (vitrinde görünen) mi? (Başlangıçta hayır)
            $table->boolean('is_main')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_images');
    }
};