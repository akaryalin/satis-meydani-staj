<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brand_models', function (Blueprint $table) {
            // Modellerin hangi kategoriye (telefon mu, tv mi) ait olduğunu tutacak sütun
            $table->unsignedBigInteger('category_id')->nullable()->after('brand_id');
            
            // İsteğe bağlı: Kategori silinirse o kategoriye ait modeller de silinsin
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('brand_models', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};