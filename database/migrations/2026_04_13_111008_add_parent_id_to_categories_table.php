<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Ana kategori ise içi boş (null) kalacak, alt kategori ise bağlandığı kategorinin ID'sini tutacak
            $table->foreignId('parent_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};