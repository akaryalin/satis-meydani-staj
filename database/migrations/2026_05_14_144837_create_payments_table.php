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
        Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ödemeyi yapan
    $table->unsignedBigInteger('ad_id')->nullable(); // Hangi ilan için? (Kurumsal üyelikte boş kalabilir)
    $table->decimal('amount', 10, 2); // Ödenen tutar
    $table->string('currency')->default('TRY');
    $table->string('payment_type'); // 'doping', 'subscription', 'store_fee' vb.
    $table->string('iyzico_token')->unique(); // İyzico'dan dönen takip anahtarı
    $table->string('status')->default('pending'); // 'success', 'failed', 'pending'
    $table->string('transaction_id')->nullable(); // İyzico'daki asıl işlem numarası
    $table->json('raw_result')->nullable(); // İleride hata bakmak için tüm cevabı saklayalım
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
