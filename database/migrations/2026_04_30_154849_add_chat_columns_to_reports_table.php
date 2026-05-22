<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Şikayet eden ve edilen kullanıcıların ID'lerini tutacak sütunlar (Boş bırakılabilir yapıyoruz ki eski ilan şikayetleri hata vermesin)
            if (!Schema::hasColumn('reports', 'reporter_id')) {
                $table->unsignedBigInteger('reporter_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('reports', 'reported_id')) {
                $table->unsignedBigInteger('reported_id')->nullable()->after('reporter_id');
            }
            
            // Eğer eski yapında 'listing_id' zorunluysa, onu da boş bırakılabilir (nullable) yapalım ki sohbet şikayetlerinde ilan olmadığı için hata patlamasın.
            // $table->unsignedBigInteger('listing_id')->nullable()->change(); 
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['reporter_id', 'reported_id']);
        });
    }
};