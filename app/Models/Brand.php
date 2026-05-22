<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Veritabanına dışarıdan eklenebilecek sütunlar
    protected $fillable = ['name', 'category_slug'];

    //Kategorilerle olan pivot tablo (Köprü) bağlantısı
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'brand_category');
    }

    // 🚀 İLİŞKİ: Bir markanın (Örn: Apple) birden fazla modeli (Örn: iPhone 14, 15) olur.
    public function models()
    {
        return $this->hasMany(BrandModel::class);
    }
}