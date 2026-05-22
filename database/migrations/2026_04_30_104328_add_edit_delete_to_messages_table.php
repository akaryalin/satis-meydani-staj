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
    Schema::table('messages', function (Blueprint $table) {
        // Okundu bilgisinden sonra bu iki sütunu ekliyoruz
        $table->boolean('is_edited')->default(false)->after('is_read');
        $table->boolean('is_deleted')->default(false)->after('is_edited');
    });
}

public function down(): void
{
    Schema::table('messages', function (Blueprint $table) {
        $table->dropColumn(['is_edited', 'is_deleted']);
    });
}
};
