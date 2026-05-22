<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $guarded = []; // Her şeyi kaydetmeye izin ver

    // --- MEVCUT İLİŞKİLER (İlan Şikayetleri İçin) ---
    
    // Şikayet edilen ilan
    public function listing() { 
        return $this->belongsTo(Listing::class); 
    }
    
    // İlanı şikayet eden kullanıcı (Eski yapı)
    public function user() { 
        return $this->belongsTo(User::class); 
    }

    // --- YENİ EKLENEN İLİŞKİLER (Kullanıcı Şikayet Sistemi İçin) ---
    
    // Sohbetten Şikayet Eden Kişi (Reporter)
    public function reporter() { 
        return $this->belongsTo(User::class, 'reporter_id'); 
    }

    // Sohbetten Şikayet Edilen Kişi (Reported)
    public function reported() { 
        return $this->belongsTo(User::class, 'reported_id'); 
    }
}