<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Telefon onayı rozeti için
            if (!Schema::hasColumn('users', 'is_phone_verified')) {
                $table->boolean('is_phone_verified')->default(false)->after('email_verified_at');
            }
            
            // Yanıt hızı özelliği için (dakika cinsinden tutacağız)
            if (!Schema::hasColumn('users', 'average_response_time')) {
                $table->integer('average_response_time')->nullable()->after('is_phone_verified');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_phone_verified', 'average_response_time']);
        });
    }
};