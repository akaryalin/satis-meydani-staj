<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Admin panelinden eklenebilecek sütunlar
    protected $fillable = ['name', 'slug', 'icon', 'parent_id'];

    // Bir kategorinin birden fazla dinamik özelliği olabilir (Örn: Vites, KM, Renk)
    public function features()
    {
        return $this->hasMany(CategoryFeature::class);
    }

    // Bir alt kategorinin bağlı olduğu üst kategori (Örn: Otomobil -> Vasıta'ya aittir)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Bir ana kategorinin alt kategorileri (Örn: Vasıta'nın -> Otomobil, Motosiklet gibi çocukları vardır)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    // Menünün aradığı o meşhur fonksiyonu geri koyuyoruz
    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}