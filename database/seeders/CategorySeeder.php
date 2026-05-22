<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Sahibinden tarzı dev kategori ağacımız
        $categories = [
            'Emlak' => [
                'icon' => '🏠',
                'sub' => ['Konut', 'İş Yeri', 'Arsa', 'Bina', 'Devren İşletme', 'Turistik Tesis']
            ],
            'Vasıta' => [
                'icon' => '🚗',
                'sub' => ['Otomobil', 'Arazi, SUV & Pickup', 'Motosiklet', 'Minivan & Panelvan', 'Ticari Araçlar', 'Deniz Araçları']
            ],
            'İkinci El' => [
                'icon' => '🛍️',
                'sub' => ['Bilgisayar', 'Cep Telefonu', 'Fotoğraf & Kamera', 'Ev Dekorasyon', 'Giyim & Ayakkabı', 'Elektronik']
            ],
            'İş Makineleri & Sanayi' => [
                'icon' => '🚜',
                'sub' => ['İş Makineleri', 'Tarım Makineleri', 'Sanayi', 'Elektrik & Enerji']
            ],
            'Yedek Parça & Aksesuar' => [
                'icon' => '⚙️',
                'sub' => ['Otomotiv Ekipmanları', 'Motosiklet Ekipmanları', 'Deniz Aracı Ekipmanları']
            ],
            'Hizmetler' => [
                'icon' => '🛠️',
                'sub' => ['Ev Tadilat', 'Nakliye', 'Temizlik', 'Tamir & Servis']
            ],
            'Özel Ders Verenler' => [
                'icon' => '📚',
                'sub' => ['Lise & Üniversite', 'İlköğretim', 'Yabancı Dil', 'Müzik & Enstrüman']
            ],
            'İş İlanları' => [
                'icon' => '💼',
                'sub' => ['Satış & Pazarlama', 'Eğitim', 'Üretim & İmalat', 'Yarı Zamanlı / Part-Time']
            ],
            'Hayvanlar Alemi' => [
                'icon' => '🐾',
                'sub' => ['Evcil Hayvanlar', 'Akvaryum Balıkları', 'Kümes Hayvanları', 'Büyükbaş & Küçükbaş']
            ],
        ];

        foreach ($categories as $mainName => $data) {
            // 1. Önce Ana Kategoriyi Oluştur (Emlak, Vasıta vs.)
            $mainCategory = Category::create([
                'name' => $mainName,
                'slug' => Str::slug($mainName),
                'icon' => $data['icon'],
            ]);

            // 2. Sonra Onun Alt Kategorilerini Döngüyle Ekle (Konut, İş Yeri vs.)
            foreach ($data['sub'] as $subName) {
                Category::create([
                    'name' => $subName,
                    'slug' => Str::slug($subName),
                    'parent_id' => $mainCategory->id, // Üst kategoriye bağlıyoruz
                ]);
            }
        }
    }
}