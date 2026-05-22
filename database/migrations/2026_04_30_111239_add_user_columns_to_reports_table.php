<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->unsignedBigInteger('reporter_id')->nullable();
            $table->unsignedBigInteger('reported_id')->nullable();
            
            // onDelete('cascade') yerine cascadeOnDelete() kullanıyoruz
            $table->foreign('reporter_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('reported_id')->references('id')->on('users')->cascadeOnDelete();
            
            if (!Schema::hasColumn('reports', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['reporter_id']);
            $table->dropForeign(['reported_id']);
            $table->dropColumn(['reporter_id', 'reported_id', 'status']);
        });
    }
};