<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandModel extends Model
{
    use HasFactory;

    // Veritabanına dışarıdan eklenebilecek sütunlar
    protected $fillable = ['brand_id', 'name'];

    // 🚀 İLİŞKİ: Bu model (Örn: 3.20i), bir markaya (Örn: BMW) aittir.
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}