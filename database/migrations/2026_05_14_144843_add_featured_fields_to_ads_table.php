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
        // 'SENIN_ILAN_TABLONUN_ADI' kısmını veritabanındaki ilan tablonun adıyla değiştir (örneğin: ilans, ilanlar, products)
        Schema::table('listings', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status'); // İlan vitrinde mi?
            $table->dateTime('featured_until')->nullable()->after('is_featured'); // Doping ne zaman bitecek?
            $table->integer('view_count')->default(0); // Şov için izlenme sayısı
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            // Rollback (geri alma) durumunda bu sütunları temizler
            $table->dropColumn(['is_featured', 'featured_until', 'view_count']);
        });
    }
};