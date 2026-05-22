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
        Schema::create('spam_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Yakalanan kullanıcı
            $table->string('model_type'); // Hangi alanda yakalandı? (Listing veya Message)
            $table->unsignedBigInteger('model_id')->nullable(); // İlanın veya Mesajın ID'si
            $table->string('reason'); // Neden yakalandı? (Küfür mü, Link mi?)
            $table->text('original_text')->nullable(); // Orijinal metin neydi (Admin görsün diye)
            $table->boolean('is_resolved')->default(false); // Admin inceledi mi?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spam_logs');
    }
};
