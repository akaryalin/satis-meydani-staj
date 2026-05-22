<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // İlan ID'sini zorunlu olmaktan çıkarıp "boş bırakılabilir (nullable)" yapıyoruz
            $table->unsignedBigInteger('listing_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->unsignedBigInteger('listing_id')->nullable(false)->change();
        });
    }
};