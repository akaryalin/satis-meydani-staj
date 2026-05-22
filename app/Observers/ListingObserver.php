<?php

namespace App\Observers;

use App\Models\Listing;
use App\Models\SpamLog;
use App\Services\SpamFilterService;

class ListingObserver
{
    /**
     * İlan veritabanına KAYDEDİLMEDEN HEMEN ÖNCE çalışır.
     */
    public function creating(Listing $listing): void
    {
        $this->checkListingForSpam($listing);
    }

    /**
     * İlan GÜNCELLENMEDEN HEMEN ÖNCE çalışır.
     */
    public function updating(Listing $listing): void
    {
        $this->checkListingForSpam($listing);
    }

    /**
     * Özel Spam Kontrol Fonksiyonumuz
     */
    private function checkListingForSpam(Listing $listing): void
    {
        $filterService = new SpamFilterService();
        
        // Başlık ve Açıklamayı birleştirip tarıyoruz
        $reason = $filterService->detectSpam($listing->title . ' ' . $listing->description);

        if ($reason) {
            // İlanı anında karantinaya al (Zabıta Onayı Bekliyor yap)
            $listing->status = 'pending'; // Kendi sistemindeki onay bekliyor statüsü neyse onu yazabilirsin

            // Zabıta Defterine Kaydet
            SpamLog::create([
                'user_id' => $listing->user_id ?? auth()->id(),
                'model_type' => 'Listing',
                'reason' => $reason,
                'original_text' => "BAŞLIK: {$listing->title} \nAÇIKLAMA: {$listing->description}"
            ]);
        }
    }
    
    // ... (Diğer boş fonksiyonlara dokunmana gerek yok)
}