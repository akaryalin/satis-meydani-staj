<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('account_type', ['individual', 'corporate'])->default('individual');
            $table->string('company_name')->nullable();
            $table->string('tax_number')->nullable();
            $table->string('store_logo')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['account_type', 'company_name', 'tax_number', 'store_logo']);
        });
    }
};