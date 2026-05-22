<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpamLog extends Model
{
    use HasFactory;

    // 🚀 Laravel'e bu sütunların güvenli olduğunu ve toplu kayıt yapılabileceğini söylüyoruz
    protected $fillable = [
        'user_id',
        'model_type',
        'model_id',
        'reason',
        'original_text',
        'is_resolved'
    ];

    // İleride Admin panelinde "Bu küfrü kim etmiş?" diye bakarken bize kullanıcının bilgilerini getirecek ilişki
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}