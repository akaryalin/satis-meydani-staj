<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Sistemin tekrar tekrar mail atmaması için kontrol sütunu
            if (!Schema::hasColumn('messages', 'is_notified')) {
                $table->boolean('is_notified')->default(false)->after('is_read');
            }
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('is_notified');
        });
    }
};