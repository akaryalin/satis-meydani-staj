<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class EmlakCategorySeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🏠 Emlak Kategorileri ve Alt Dalları Yükleniyor...');

        // ====================================================================
        // 1. EMLAK (ÖZEL 4 KADEMELİ YAPI) - ORİJİNAL KOD
        // ====================================================================
        $emlak = Category::firstOrCreate(['slug' => 'emlak'], ['name' => 'Emlak', 'icon' => '🏠', 'parent_id' => null]);

        $emlakAgaci = [
            'Konut' => [
                'durumlar' => ['Satılık', 'Kiralık', 'Turistik Günlük Kiralık', 'Devren Satılık Konut'],
                'tipler' => ['Daire', 'Rezidans', 'Müstakil Ev', 'Villa', 'Çiftlik Evi', 'Köşk & Konak', 'Yalı', 'Yalı Dairesi', 'Yazlık', 'Kooperatif']
            ],
            'İş Yeri' => [
                'durumlar' => ['Satılık', 'Kiralık', 'Devren Satılık', 'Devren Kiralık'],
                'tipler' => [
                    'Akaryakıt İstasyonu', 'Apartman Dairesi', 'Atölye', 'AVM', 'Büfe', 'Büro & Ofis', 'Çiftlik', 'Depo & Antrepo', 'Düğün Salonu', 
                    'Dükkan & Mağaza', 'Enerji Santrali', 'Fabrika & Üretim Tesisi', 'Garaj & Park Yeri', 'İmalathane', 'İş Hanı Katı & Ofisi', 
                    'Kafe & Bar', 'Kantin', 'Kır & Kahvaltı Bahçesi', 'Kıraathane', 'Komple Bina', 'Maden Ocağı', 'Otopark & Garaj', 'Oto Yıkama & Kuaför', 
                    'Pastane, Fırın & Tatlıcı', 'Pazar Yeri', 'Plaza', 'Plaza Katı & Ofisi', 'Radyo İstasyonu & TV Kanalı', 'Restoran & Lokanta', 
                    'Rezidans Katı & Ofisi', 'Sağlık Merkezi', 'SPA, Hamam & Sauna', 'Spor Tesisi', 'Villa', 'Yurt'
                ]
            ],
            'Arsa' => ['durumlar' => ['Kat Karşılığı Satılık', 'Satılık', 'Kiralık'], 'tipler' => []],
            'Bina' => ['durumlar' => ['Satılık', 'Kiralık'], 'tipler' => []],
            'Konut Projeleri' => ['durumlar' => [], 'tipler' => []],
            'Devre Mülk' => ['durumlar' => [], 'tipler' => []],
            'Turistik Tesis' => ['durumlar' => [], 'tipler' => []]
        ];

        foreach ($emlakAgaci as $altKategoriAdi => $detay) {
            $altKategori = Category::firstOrCreate(['slug' => Str::slug("emlak-{$altKategoriAdi}")], ['name' => $altKategoriAdi, 'parent_id' => $emlak->id]);
            foreach ($detay['durumlar'] as $durumAdi) {
                $durumKategorisi = Category::firstOrCreate(['slug' => Str::slug("emlak-{$altKategoriAdi}-{$durumAdi}")], ['name' => $durumAdi, 'parent_id' => $altKategori->id]);
                foreach ($detay['tipler'] as $tipAdi) {
                    Category::firstOrCreate(['slug' => Str::slug("emlak-{$altKategoriAdi}-{$durumAdi}-{$tipAdi}")], ['name' => $tipAdi, 'parent_id' => $durumKategorisi->id]);
                }
            }
        }
    }
}