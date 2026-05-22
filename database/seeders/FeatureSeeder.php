<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    public function run()
    {
        // Otomobil kategorisini bulalım
        $otomobil = Category::where('name', 'Otomobil')->first();

        if ($otomobil) {
            $features = [
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Yıl',
                    'type' => 'number',
                    'options' => null,
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Yakıt Tipi',
                    'type' => 'select',
                    'options' => json_encode(['Benzin', 'Benzin & LPG', 'Dizel', 'Hibrit', 'Elektrikli']),
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Vites',
                    'type' => 'select',
                    'options' => json_encode(['Manuel', 'Otomatik', 'Yarı Otomatik']),
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Araç Durumu',
                    'type' => 'select',
                    'options' => json_encode(['İkinci El', 'Sıfır']),
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'KM',
                    'type' => 'number',
                    'options' => null,
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Kasa Tipi',
                    'type' => 'select',
                    'options' => json_encode(['Cabrio', 'Coupe', 'Coupe 4 kapı', 'Hatchback 3 kapı', 'Hatchback 5 kapı', 'Sedan', 'Station Wagon', 'MPV', 'Roadster']),
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Motor Gücü',
                    'type' => 'number', // 100 HP, 150 HP gibi min-max girilecek
                    'options' => null,
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Motor Hacmi',
                    'type' => 'number', // 1300 cc, 1600 cc gibi min-max girilecek
                    'options' => null,
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Çekiş',
                    'type' => 'select',
                    'options' => json_encode(['Önden Çekiş', 'Arkadan İtiş', '4WD (Sürekli)', 'AWD (Elektronik)']),
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Renk',
                    'type' => 'select',
                    'options' => json_encode(['Bej', 'Beyaz', 'Bordo', 'Füme', 'Gri', 'Gümüş Gri', 'Kahverengi', 'Kırmızı', 'Lacivert', 'Mavi', 'Siyah', 'Yeşil']),
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Garanti',
                    'type' => 'select',
                    'options' => json_encode(['Evet', 'Hayır']),
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Ağır Hasar Kayıtlı',
                    'type' => 'select',
                    'options' => json_encode(['Evet', 'Hayır']),
                    'is_filterable' => true,
                    'is_required' => true,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Plaka / Uyruk',
                    'type' => 'select',
                    'options' => json_encode(['Türkiye (TR) Plakalı', 'Yabancı Plakalı', 'Mavi Plakalı', 'Misafir Plakalı']),
                    'is_filterable' => true,
                    'is_required' => false,
                ],
                [
                    'category_id' => $otomobil->id,
                    'name' => 'Takaslı',
                    'type' => 'select',
                    'options' => json_encode(['Evet', 'Hayır']),
                    'is_filterable' => true,
                    'is_required' => false,
                ]
            ];

            DB::table('features')->insert($features);
            $this->command->info('Otomobil dinamik özellikleri (Sahibinden formatı) sisteme eksiksiz işlendi!');
        }
    }
}