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
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Hangi kategoriye ait?
            $table->string('name'); // Özellik Adı (Örn: "Yakıt Tipi")
            $table->string('type'); // Veri Tipi: 'number', 'select', 'boolean'
            $table->json('options')->nullable(); // Seçenekler (Örn: ["Benzin", "Dizel"])
            $table->boolean('is_filterable')->default(true); // Sol menüde çıksın mı?
            $table->boolean('is_required')->default(false); // Formda zorunlu mu?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
