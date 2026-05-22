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
    Schema::create('brands', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Marka Adı (Örn: BMW, Apple)
        $table->string('category_slug')->nullable(); // Hangi kategoriye ait? (Örn: otomobil, cep-telefonu)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
