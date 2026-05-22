<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteFeedback extends Model
{
    use HasFactory;

    // Tablo adını netleştiriyoruz (Hata almamak için önemli)
    protected $table = 'site_feedbacks';

    // Tüm alanlara toplu veri girişine izin veriyoruz
    protected $guarded = [];

    /**
     * Mesajı gönderen kullanıcı ile ilişki
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}