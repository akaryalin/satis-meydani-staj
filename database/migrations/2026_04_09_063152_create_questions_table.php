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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->onDelete('cascade'); // Hangi ilana soruldu?
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Kim sordu?
            $table->text('question'); // Sorunun kendisi
            $table->text('answer')->nullable(); // Satıcının cevabı (İlk başta boş olacak)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
