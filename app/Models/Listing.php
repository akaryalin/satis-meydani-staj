<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 
        'description', 'price', 'location', 'image', 'status', 'details',
        // VİTRİN İLANI ALANLARI (Yeni Eklendi)
        'is_showcase', 'showcase_until'
    ];
    
    // JSON formatındaki dinamik özellikleri ve tarihleri kod içinde otomatik işler
    protected $casts = [
        'details' => 'array',
        'showcase_until' => 'datetime', // Vitrin süresini tarihe çevirir (İleride çok işimize yarayacak)
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   public function category()
    {
        // Laravel'in filtrelerini zorla kırıp kategoriyi getiriyoruz!
        return $this->belongsTo(Category::class, 'category_id', 'id')->withoutGlobalScopes();
    }

    public function images()
    {
        return $this->hasMany(ListingImage::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
    // Bir ilanın birden çok sorusu olabilir
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('created_at', 'desc');
    }
}