<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\BrandModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandModelSeeder extends Seeder
{
    public function run(): void
    {
        // 🚀 İŞTE DÜNYANIN EN ÇOK KULLANILAN MARKA & MODEL MEGA PAKETİ
        $megaPaket = [
            'Otomobil' => [
                'Audi' => ['A3', 'A4', 'A5', 'A6', 'Q3', 'Q5', 'Q7'],
                'BMW' => ['1 Serisi', '3 Serisi', '4 Serisi', '5 Serisi', 'X1', 'X3', 'X5'],
                'Mercedes - Benz' => ['A Serisi', 'C Serisi', 'E Serisi', 'CLA', 'GLA', 'GLC'],
                'Volkswagen' => ['Golf', 'Passat', 'Polo', 'Tiguan', 'T-Roc'],
                'Renault' => ['Clio', 'Megane', 'Taliant', 'Captur'],
                'Fiat' => ['Egea', 'Fiorino', 'Doblo', 'Panda'],
                'Toyota' => ['Corolla', 'Yaris', 'C-HR', 'Hilux']
            ],
            'Cep Telefonu' => [
                'Apple' => ['iPhone 11', 'iPhone 12', 'iPhone 13', 'iPhone 14', 'iPhone 15', 'iPhone 15 Pro Max'],
                'Samsung' => ['Galaxy S22', 'Galaxy S23', 'Galaxy S24 Ultra', 'Galaxy A54', 'Galaxy Z Fold 5'],
                'Xiaomi' => ['Redmi Note 12', 'Redmi Note 13 Pro', 'Poco X5', 'Mi 13', 'Mi 14'],
                'Huawei' => ['P60 Pro', 'Mate 50', 'Nova 11']
            ],
            'Dizüstü (Notebook)' => [
                'Apple' => ['MacBook Air M1', 'MacBook Air M2', 'MacBook Pro M3'], 
                'Asus' => ['ZenBook', 'VivoBook', 'ROG Strix', 'TUF Gaming'],
                'Lenovo' => ['IdeaPad', 'ThinkPad', 'Legion', 'Yoga'],
                'HP' => ['Pavilion', 'Victus', 'Omen', 'Spectre'],
                'MSI' => ['Katana', 'Stealth', 'Cyborg', 'Raider']
            ],
            'Televizyon' => [
                'Samsung' => ['QLED 4K', 'Neo QLED 8K', 'Crystal UHD', 'The Frame'], 
                'LG' => ['OLED evo', 'QNED', 'NanoCell', 'UHD 4K'],
                'Sony' => ['Bravia XR', 'Bravia OLED', 'Bravia LED'],
                'Philips' => ['Ambilight OLED', 'Ambilight LED', 'Pus Serisi']
            ],
            'Motosiklet' => [
                'Honda' => ['PCX 125', 'Dio', 'Forza 250', 'CBR 650R'],
                'Yamaha' => ['NMAX 155', 'XMAX 250', 'MT-07', 'R25'],
                'Kawasaki' => ['Ninja 250', 'Z400', 'Z900'],
                'Suzuki' => ['Address', 'Burgman', 'GSX-R1000']
            ]
        ];

        foreach ($megaPaket as $kategoriAdi => $markalar) {
            $kategori = Category::where('name', $kategoriAdi)->first();

            if ($kategori) {
                foreach ($markalar as $markaAdi => $modeller) {
                    
                    $marka = Brand::firstOrCreate(
                        ['name' => $markaAdi],
                        ['category_slug' => Str::slug($kategoriAdi)] 
                    );

                    DB::table('brand_category')->insertOrIgnore([
                        'brand_id' => $marka->id,
                        'category_id' => $kategori->id
                    ]);

                    foreach ($modeller as $modelAdi) {
                        try {
                            BrandModel::firstOrCreate([
                                'name' => $modelAdi,
                                'brand_id' => $marka->id,
                                'category_id' => $kategori->id 
                            ]);
                        } catch (\Exception $e) {
                            BrandModel::firstOrCreate([
                                'name' => $modelAdi,
                                'brand_id' => $marka->id
                            ]);
                        }
                    }
                }
            }
        }
    }
}