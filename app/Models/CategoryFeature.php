<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryFeature extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'type', 'options'];

    // JSON formatındaki seçenekleri kod içinde otomatik Array (Dizi) olarak kullanmamızı sağlar
    protected $casts = [
        'options' => 'array', 
    ];

    // Bu özellik hangi kategoriye ait?
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}