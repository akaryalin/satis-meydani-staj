<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brand_models', function (Blueprint $table) {
            // Sonsuz derinlik için kendisini (başka bir modeli) işaret eden parent_id sütunu
            $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            
            // Eğer üst model silinirse, altındaki paketler de silinsin
            $table->foreign('parent_id')->references('id')->on('brand_models')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('brand_models', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};