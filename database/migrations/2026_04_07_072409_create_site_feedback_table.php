<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('site_feedbacks', function (Blueprint $table) {
            $table->id();
            // Üye girişi zorunlu değilse null olabilir, sildiğinde mesajlar kalır
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); 
            
            $table->string('subject')->nullable(); // Öneri konusu (Admin panelinde başlık olur)
            $table->text('message');               // İstek/Öneri mesajı
            $table->boolean('is_read')->default(false); // Admin okudu mu?
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_feedbacks');
    }
};