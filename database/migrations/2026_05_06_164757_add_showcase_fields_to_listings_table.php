<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('listings', function (Blueprint $table) {
            // Vitrin ilanı mı? (Evet/Hayır)
            $table->boolean('is_showcase')->default(false);
            // Ne zamana kadar vitrinde kalacak?
            $table->timestamp('showcase_until')->nullable();
        });
    }

    public function down()
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['is_showcase', 'showcase_until']);
        });
    }
};