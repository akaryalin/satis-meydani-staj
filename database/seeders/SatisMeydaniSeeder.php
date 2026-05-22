<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SatisMeydaniSeeder extends Seeder
{
    public function run()
    {
        // Terminal ekranını temizleyip şık bir başlangıç yapıyoruz
        $this->command->info('🚀 Satış Meydanı Veritabanı İnşası Başlıyor...');

        // Alt dosyaları (Seeder'ları) sırasıyla çağırıyoruz
        $this->call([
            EmlakCategorySeeder::class,       // 1. Önce Emlak Ağacı
            MainCategorySeeder::class,        // 2. Sonra Diğer Ana Kategoriler
            VehicleBrandModelSeeder::class,   // 3. En Son Marka ve Modeller (Çünkü kategoriler hazır olmalı)
        ]);

        // Kapanış mesajı
        $this->command->info('✅ EFSANE! Tüm kategoriler, markalar ve modeller kusursuz bir şekilde sisteme işlendi.');
    }
}