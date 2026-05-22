<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Message;
use App\Notifications\OfflineMessageNotification;

class CheckOfflineMessages extends Command
{
    // Terminalden bu robotu çalıştırmak için kullanacağımız isim
    protected $signature = 'chat:check-offline';
    protected $description = '10 dakikadan eski okunmamış mesajları bulur ve e-posta atar.';

    public function handle()
    {
        $this->info('Bekçi çalıştı: Okunmayan mesajlar taranıyor...');

        // 10 dakikadan eski, OKUNMAMIŞ ve henüz MAİL ATILMAMIŞ mesajları bul
        $onDakikaOnce = now()->subMinutes(10);

        $eskiMesajlar = Message::with(['user', 'conversation.receiver', 'conversation.sender'])
            ->where('is_read', false)
            ->where('is_notified', false)
            ->where('created_at', '<', $onDakikaOnce)
            ->get();

        $sayac = 0;

        foreach ($eskiMesajlar as $mesaj) {
            // Mesajı kim alacak bulalım (Gönderen dışındaki kişi)
            $alici = ($mesaj->conversation->sender_id === $mesaj->user_id) 
                        ? $mesaj->conversation->receiver 
                        : $mesaj->conversation->sender;

            // Alıcıya mail at
            if ($alici) {
                $alici->notify(new OfflineMessageNotification($mesaj->user->name, $mesaj->body));
                
                // Sistemin tekrar tekrar mail atmasını engellemek için işaretle
                $mesaj->update(['is_notified' => true]);
                $sayac++;
            }
        }

        $this->info("Tarama bitti! Toplam {$sayac} kişiye çevrimdışı maili gönderildi.");
    }
}