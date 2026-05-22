<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Listing;
use Carbon\Carbon;

class ArchiveOldListings extends Command
{
    // Terminalden bu robotu manuel çalıştırmak istersek kullanacağımız şifre
    protected $signature = 'ilanlar:arsivle';

    // Robotun ne iş yaptığını anlatan açıklama
    protected $description = '30 günü dolduran aktif ilanları otomatik olarak yayından kaldırır/arşivler.';

    public function handle()
    {
        // 30 gün öncesinin tarihini alıyoruz
        $otuzGunOnce = Carbon::now()->subDays(30);

        // Durumu aktif olan ve 30 günden daha eski ilanları bul
        $eskiIlanlar = Listing::where('status', 'active')
                              ->where('created_at', '<', $otuzGunOnce)
                              ->get();

        $sayac = 0;

        foreach ($eskiIlanlar as $ilan) {
            // İlanın durumunu 'expired' (süresi doldu) veya 'sold' (yayından kalktı) yapıyoruz.
            // Senin sisteminde yayından kalkanlar 'sold' olduğu için 'sold' yapıyorum.
            $ilan->status = 'sold';
            $ilan->save();

            // NOT: İleride istersen buraya satıcıya "İlan süren bitti" maili atan bir kod ekleyebiliriz.

            $sayac++;
        }

        // Robota işinin bittiğini bildir
        $this->info("Temizlik tamamlandı usta! Toplam {$sayac} adet eski ilan yayından kaldırıldı. 🧹✨");
    }
}