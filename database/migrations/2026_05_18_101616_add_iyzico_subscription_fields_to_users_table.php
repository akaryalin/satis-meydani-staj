<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eğer daha önceden account_type, company_name vb. eklemediysen hata vermesin diye kontrol ediyoruz
            if (!Schema::hasColumn('users', 'account_type')) {
                $table->string('account_type')->default('bireysel')->after('email'); // bireysel veya kurumsal
            }
            if (!Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('account_type');
            }
            if (!Schema::hasColumn('users', 'tax_number')) {
                $table->string('tax_number')->nullable()->after('company_name');
            }
            
            // 🚀 İYZİCO ABONELİK SİSTEMİ İÇİN GEREKEN YENİ SÜTUNLAR
            $table->string('iyzico_subscription_reference')->nullable()->after('tax_number')->comment('İyzico Abonelik Referans Kodu');
            $table->string('subscription_status')->default('inactive')->after('iyzico_subscription_reference')->comment('Abonelik Durumu: active, inactive, pending');
            $table->timestamp('subscription_ends_at')->nullable()->after('subscription_status')->comment('Abonelik Bitiş/Yenilenme Tarihi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'iyzico_subscription_reference',
                'subscription_status',
                'subscription_ends_at'
            ]);
            // company_name, tax_number, account_type sütunlarını bilerek silmiyoruz, verilerin kaybolmasın.
        });
    }
};