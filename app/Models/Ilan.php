<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ilan extends Model
{
    use HasFactory;

    // Veritabanına kaydedilmesine izin verdiğimiz alanlar
    protected $fillable = [
        'baslik',
        'aciklama',
        'fiyat',
        'kategori',
        'resim',
        'user_id',
    ];

    // İlanın sahibine (User) ulaşmak için ilişki
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
