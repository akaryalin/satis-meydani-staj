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
        Schema::table('users', function (Blueprint $table) {
            // google_id sütununu email'den hemen sonraya ekliyoruz
            $table->string('google_id')->nullable()->after('email');
            
            // Mevcut password sütununu boş bırakılabilir (nullable) yapıyoruz
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Geri alma işlemi olursa google_id'yi sil
            $table->dropColumn('google_id');
            
            // password sütununu tekrar zorunlu hale getir
            $table->string('password')->nullable(false)->change();
        });
    }
};