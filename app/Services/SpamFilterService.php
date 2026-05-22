<?php

namespace App\Services;

class SpamFilterService
{
    // Yasaklı Kelimeler Listesi
    protected array $badWords = [
        'aptal', 'salak', 'dolandırıcı', 'şerefsiz', 'gerizekalı', 'sahtekar', 'o.ç'
    ];

    /**
     * Metni inceler, sorun varsa nedenini döndürür. Sorun yoksa false döner.
     */
    public function detectSpam(?string $text)
    {
        if (empty($text)) return false;

        // A. Link Kontrolü
        $urlPattern = '/(https?:\/\/[^\s]+)|(www\.[^\s]+)|([^\s]+\.(com|net|org|tr|xyz))/i';
        if (preg_match($urlPattern, $text)) {
            return 'Dış Bağlantı (Link) Paylaşımı';
        }

        // B. Küfür Kontrolü
        foreach ($this->badWords as $word) {
            if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $text)) {
                return 'Argo / Küfürlü İçerik';
            }
        }

        return false;
    }

    /**
     * Mesajlar için sansür uygulama motoru
     */
    public function censorText(?string $text)
    {
        if (empty($text)) return $text;

        // 1. Linkleri Sansürle
        $urlPattern = '/(https?:\/\/[^\s]+)|(www\.[^\s]+)|([^\s]+\.(com|net|org|tr|xyz))/i';
        $text = preg_replace($urlPattern, '[LİNK ENGELLENDİ]', $text);

        // 2. Küfürleri Yıldızla (***)
        foreach ($this->badWords as $word) {
            $replacement = str_repeat('*', mb_strlen($word));
            $text = preg_replace('/\b' . preg_quote($word, '/') . '\b/i', $replacement, $text);
        }

        return $text;
    }
}