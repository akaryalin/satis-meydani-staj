<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class MainCategorySeeder extends Seeder
{
    public function run()
    {
        $this->command->info('📦 Diğer Ana Kategoriler ve Alt Dalları Yükleniyor...');

        // ====================================================================
        // 2. DİĞER TÜM ANA KATEGORİLER VE ALT DALLARI - ORİJİNAL KOD
        // ====================================================================
        $digerKategoriler = [
            'Vasıta' => [
                'icon' => '🚗',
                'alt_kategoriler' => ['Otomobil', 'Arazi, SUV & Pickup', 'Elektrikli Araçlar', 'Motosiklet', 'Minivan & Panelvan', 'Ticari Araçlar', 'Kiralık Araçlar', 'Deniz Araçları', 'Hasarlı Araçlar', 'Karavan', 'Klasik Araçlar', 'Hava Araçları', 'ATV', 'UTV', 'Engelli Plakalı Araçlar']
            ],
            'İş İlanları' => [
                'icon' => '💼',
                'alt_kategoriler' => ['Avukatlık & Hukuki Danışmanlık', 'Eğitim', 'Eğlence & Aktivite', 'Güzellik & Bakım', 'IT & Yazılım Geliştirme', 'İnsan Kaynakları', 'İnşaat & Yapı', 'İşletme & Stratejik Yönetim', 'Koruma & Güvenlik', 'Lojistik & Taşıma', 'Mağazacılık ve Perakendecilik', 'Muhasebe, Finans & Bankacılık', 'Mühendislik', 'Müşteri Hizmetleri', 'Ofis Yönetimi & İdari İşler', 'Part Time & Ek İş Fırsatları', 'Pazarlama & Ürün Yönetimi', 'Radyo, Sinema & Televizyon', 'Restoran & Konaklama', 'Sağlık', 'Satış', 'Tamir & Bakım', 'Tarım & Hayvancılık', 'Tasarım & Yaratıcılık', 'Tekstil & Konfeksiyon', 'Üretim & İmalat']
            ],
            'Hayvanlar Alemi' => [
                'icon' => '🐾',
                'alt_kategoriler' => ['Aksesuar & Ekipman', 'Yem & Mama', 'Evcil Hayvanlar', 'Akvaryum Balıkları', 'Kümes Hayvanları', 'Büyükbaş Hayvanlar', 'Küçükbaş Hayvanlar', 'Deniz Canlıları']
            ],
            'İkinci El ve Sıfır Alışveriş' => [
                'icon' => '🛍️',
                'alt_kategoriler' => ['Bilgisayar', 'Cep Telefonu & Aksesuar', 'Fotoğraf & Kamera', 'Ev Dekorasyon', 'Ev Elektroniği', 'Elektrikli Ev Aletleri', 'Giyim & Aksesuar', 'Saat', 'Anne & Bebek', 'Kişisel Bakım & Kozmetik', 'Hobi & Oyuncak', 'Oyunculara Özel', 'Kitap, Dergi & Film', 'Müzik', 'Spor', 'Takı & Mücevher', 'Koleksiyon', 'Antika', 'Bahçe & Yapı Market', 'Teknik Elektronik', 'Ofis & Kırtasiye', 'Yiyecek & İçecek', 'Diğer Her Şey']
            ],
            'İş Makineleri & Sanayi' => [
                'icon' => '🏗️',
                'alt_kategoriler' => ['İş Makineleri', 'Tarım Makineleri', 'Sanayi', 'Elektrik & Enerji']
            ],
            'Ustalar ve Hizmetler' => [
                'icon' => '🔧',
                'alt_kategoriler' => ['Ev Tadilat & Dekorasyon', 'Nakliye', 'Araç Servis & Bakım', 'Tamirat & Teknik Servis', 'Düğün & Etkinlik', 'Diğer']
            ],
            'Özel Ders Verenler' => [
                'icon' => '📚',
                'alt_kategoriler' => ['Lise & Üniversite', 'İlkokul & Ortaokul', 'Yabancı Dil', 'Bilgisayar', 'Direksiyon', 'Spor', 'Sanat', 'Dans', 'Müzik & Enstrüman', 'Tiyatro & Oyunculuk', 'Kişisel Gelişim', 'Mesleki Dersler', 'Özel Eğitim', 'Çocuk Gelişimi', 'Güzel Konuşma & Diksiyon', 'Fotoğrafçılık']
            ]
        ];

        foreach ($digerKategoriler as $anaKategoriAdi => $veri) {
            $anaKategori = Category::firstOrCreate(['slug' => Str::slug($anaKategoriAdi)], ['name' => $anaKategoriAdi, 'icon' => $veri['icon'], 'parent_id' => null]);
            foreach ($veri['alt_kategoriler'] as $altKategoriAdi) {
                Category::firstOrCreate(['slug' => Str::slug("{$anaKategoriAdi}-{$altKategoriAdi}")], ['name' => $altKategoriAdi, 'parent_id' => $anaKategori->id]);
            }
        }
    }
}