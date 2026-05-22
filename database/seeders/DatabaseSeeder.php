<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. KENDİ ADMİN HESABINI OTOMATİK YARAT
        User::firstOrCreate(
            ['email' => 'akaryalin17@gmail.com'], 
            [
                'name' => 'Yalın',
                'password' => Hash::make('12345678'), 
                'is_admin' => 1 
            ]
        );

        // 2. ORTAK ALT TİPLERİ TANIMLAYALIM (Kod kalabalığını önler)
        $konutAltTipler = [
            'Daire', 'Rezidans', 'Müstakil Ev', 'Villa', 'Çiftlik Evi', 
            'Köşk & Konak', 'Yalı', 'Yalı Dairesi', 'Yazlık', 'Kooperatif'
        ];

        $isYeriAltTipler = [
            'Akaryakıt İstasyonu', 'Apartman Dairesi', 'Atölye', 'AVM', 'Büfe', 'Büro & Ofis', 
            'Çiftlik', 'Depo & Antrepo', 'Düğün Salonu', 'Dükkan & Mağaza', 'Enerji Santrali', 
            'Fabrika & Üretim Tesisi', 'Garaj & Park Yeri', 'İmalathane', 'İş Hanı Katı & Ofisi', 
            'Kafe & Bar', 'Kantin', 'Kır & Kahvaltı Bahçesi', 'Kıraathane', 'Komple Bina', 
            'Maden Ocağı', 'Otopark & Garaj', 'Oto Yıkama & Kuaför', 'Pastane, Fırın & Tatlıcı', 
            'Pazar Yeri', 'Plaza', 'Plaza Katı & Ofisi', 'Radyo İstasyonu & TV Kanalı', 
            'Restoran & Lokanta', 'Rezidans Katı & Ofisi', 'Sağlık Merkezi', 'SPA, Hamam & Sauna', 
            'Spor Tesisi', 'Villa', 'Yurt'
        ];

        // 3. SONSUZ DERİNLİKLİ MEGA KATEGORİ AĞACI
        $kategoriAgaci = [
            'Emlak' => [
                'Konut' => [
                    'Satılık' => $konutAltTipler,
                    'Kiralık' => $konutAltTipler,
                    'Devren Satılık' => $konutAltTipler,
                    'Devren Kiralık' => $konutAltTipler,
                ],
                'İş Yeri' => [
                    'Satılık' => $isYeriAltTipler,
                    'Kiralık' => $isYeriAltTipler,
                    'Devren Satılık' => $isYeriAltTipler,
                    'Devren Kiralık' => $isYeriAltTipler,
                ],
                'Arsa' => ['Kat Karşılığı Satılık', 'Satılık', 'Kiralık'], 
                'Konut Projeleri' => ['Satılık', 'Kiralık'], 
                'Bina' => ['Satılık', 'Kiralık'], 
                'Devre Mülk' => ['Satılık', 'Kiralık'], 
                'Turistik Tesis' => ['Satılık', 'Kiralık']
            ],
            'Vasıta' => [
                'Otomobil', 'Arazi, SUV & Pickup', 'Elektrikli Araçlar', 'Motosiklet', 'Minivan & Panelvan', 
                'Ticari Araçlar', 'Kiralık Araçlar', 'Deniz Araçları', 'Hasarlı Araçlar', 'Karavan', 
                'Klasik Araçlar', 'Hava Araçları', 'ATV', 'UTV'
            ],
            'İkinci El ve Sıfır Alışveriş' => [
                'Bilgisayar' => ['Dizüstü (Notebook)', 'Masaüstü', 'Tablet', 'Çevre Birimleri', 'Aksesuarlar', 'Monitör', 'Sunucu (Server)', 'Domain, Hosting & Yazılım'],
                'Cep Telefonu & Aksesuar' => ['Cep Telefonu', 'Aksesuar', 'Yedek Parça', 'Numara', 'Giyilebilir Teknoloji'],
                'Fotoğraf & Kamera' => ['Dijital Fotoğraf Makinesi', 'Lens & Filtre', 'Lens Aksesuarları', 'Video Kamera', 'Analog Fotoğraf Makinesi', 'Aksesuarlar', 'Yedek Parça', 'Stüdyo', 'Dürbün', 'Mikroskop', 'Teleskop', 'Kiralık Ürünler'],
                'Ev Dekorasyon' => ['Mobilya', 'Dekoratif Ürünler', 'El İşi & Sanat', 'Aydınlatma', 'Ev Tekstili', 'Mutfak Gereçleri', 'Temizlik Malzemeleri', 'Toplu Satış'],
                'Ev Elektroniği' => ['Televizyon', 'Uydu & Ekipmanları', 'Ev Sinema Sistemleri', 'Ev Müzik Sistemleri', 'Taşınabilir Ses Sistemleri', 'Güvenlik Sistemleri', 'Akıllı Ev Sistemleri', 'Telefon', 'Toplu Satış'],
                'Elektrikli Ev Aletleri' => ['Küçük Ev Aletleri', 'Beyaz Eşya', 'Isıtma, Soğutma & Havalandırma'],
                'Giyim & Aksesuar' => ['Kadın', 'Erkek', 'Üniseks', 'Çocuk Giyim', 'Evlilik & Düğün', 'Kostüm', 'Valiz & Bavul', 'Toplu Satış'],
                'Saat' => ['Kol Saati', 'Kum Saati', 'Cep Saati', 'Masa Saati', 'Duvar Saati', 'Takı Saat', 'Parça & Aksesuar', 'Toplu Satış'],
                'Anne & Bebek' => ['Anı & Kutlama', 'Banyo Ürünleri', 'Bebek Bezi', 'Bebek Giyim', 'Bebek Oyuncakları', 'Beslenme', 'Emzirme', 'Ev Tekstili', 'Sağlık & Hijyen', 'Taşıma', 'Mobilya', 'Oda Süsü', 'Güvenlik', 'Toplu Satış'],
                'Kişisel Bakım & Kozmetik' => ['Parfüm', 'Saç Bakımı', 'Vücut Bakımı', 'Yüz Bakımı', 'Makyaj', 'Tıraş', 'Epilasyon', 'Ağız & Diş', 'El, Ayak & Tırnak', 'Hijyenik Ürünler', 'Profesyonel Ekipmanlar', 'Zayıflama Ürünleri', 'Toplu Satış'],
                'Hobi & Oyuncak' => ['Diecast Model', 'RC Araçlar', 'Oyuncak', 'Aksiyon Figürleri', 'Koleksiyon Kartları', 'Maket', 'Puzzle & Yapboz', 'Masa & Kutu Oyunları', 'Ticari Oyun Ürünleri', 'Toplu Satış'],
                'Oyunculara Özel' => ['Oyun Bilgisayarı', 'Oyun Konsolu', 'Oyuncu Ekipmanları', 'Oyunlar'],
                'Kitap, Dergi & Film' => ['Film', 'Dergi', 'Kaynak & Bilgi Kitapları', 'Eğitim & Sözlük', 'Edebiyat', 'Çizgi Roman', 'Çocuk Kitapları', 'Yabancı Dilde Kitaplar', 'Kitap Elektroniği & Aksesuar', 'Toplu Satış'],
                'Müzik' => ['Müzik Aletleri', 'Albümler', 'DJ Ekipmanları', 'Stüdyo Ekipmanları', 'Sahne Sistemleri'],
                'Spor' => ['Bisiklet', 'Taraftar Ürünleri', 'Fitness & Kondisyon', 'Vücut Geliştirme', 'Pilates, Yoga & Jimnastik', 'Takım Sporları', 'Atletizm', 'Doğa Sporları', 'Dövüş Sporları', 'Kış Sporları', 'Raket Sporları', 'Salon Oyunları', 'Sıra Dışı Sporlar', 'Su Sporları', 'Üyelikler', 'Toplu Satış'],
                'Takı & Mücevher' => ['Yüzük', 'Kolye', 'Küpe', 'Bileklik & Bilezik', 'Takı Seti', 'Takı Malzemeleri', 'Aksesuar', 'Toplu Satış'],
                'Koleksiyon' => ['Objeler', 'Yazılı & Basılı Ürünler', 'İmzalı Ürünler & Fotoğraflar', 'Kartpostal & Poster', 'Para & Madalya', 'Posta Pulu'],
                'Antika' => ['Aydınlatma', 'Bahçe, Ev & Mimari', 'Dekorasyon Ürünleri', 'Denizcilik', 'Enstrüman', 'Kitap & Belge', 'Makine', 'Mobilya', 'Objeler', 'Oyuncak', 'Tekstil Ürünleri', 'Aksesuar', 'Toplu Satış'],
                'Bahçe & Yapı Market' => ['Bahçe', 'Yapı Malzemeleri', 'El Aletleri', 'Prefabrik Yapılar', 'İş Güvenliği & Elbiseleri', 'Toplu Satış'],
                'Teknik Elektronik' => ['Devre & Montaj', 'El Feneri & Lazer', 'Güç Kaynağı', 'Lisanssız Telsiz', 'Metal Dedektörü', 'Pil', 'Terazi', 'Test & Ölçüm Cihazı', 'Yedek Parça', 'Toplu Satış'],
                'Ofis & Kırtasiye' => ['Ofis Makineleri', 'Kırtasiye', 'Ofis Mobilyaları', 'Okul Mobilyaları', 'Toplu Satış'],
                'Yiyecek & İçecek' => ['Baharat', 'Bakliyat', 'Et & Balık', 'Hazır Gıda', 'İçecek', 'Kuruyemiş', 'Meyve & Sebze', 'Pastane & Fırın', 'Şarküteri', 'Şekerli Besinler', 'Gıda Paketi', 'Toplu Satış'],
                'Diğer Her Şey' => ['Dövme Ekipmanları', 'Haşere & Fare Kovucu', 'Konser & Etkinlik Biletleri', 'Marka Satışı', 'Satılık Şirket', 'Otomatlar', 'Sıra Dışı Ürünler', 'Özel Gün & Kutlama', 'Reklam & Promosyon Ürünleri', 'Tek Kullanımlık Ürünler', 'Tütün Aksesuarları', 'Diğer']
            ],
            'İş İlanları' => [
                'Avukatlık & Hukuki Danışmanlık', 'Eğitim', 'Eğlence & Aktivite', 'Güzellik & Bakım', 
                'IT & Yazılım Geliştirme', 'İnsan Kaynakları', 'İnşaat & Yapı', 'İşletme & Stratejik Yönetim', 
                'Koruma & Güvenlik', 'Lojistik & Taşıma', 'Mağazacılık ve Perakendecilik', 
                'Muhasebe, Finans & Bankacılık', 'Mühendislik', 'Müşteri Hizmetleri', 
                'Ofis Yönetimi & İdari İşler', 'Part Time & Ek İş Fırsatları', 'Pazarlama & Ürün Yönetimi', 
                'Radyo, Sinema & Televizyon', 'Restoran & Konaklama', 'Sağlık', 'Satış', 
                'Tamir & Bakım', 'Tarım & Hayvancılık', 'Tasarım & Yaratıcılık', 'Tekstil & Konfeksiyon', 
                'Üretim & İmalat'
            ],
            'İş Makineleri & Sanayi' => [
                'İş Makineleri' => ['Satılık', 'Kiralık', 'Yedek Parça & Ataşman'],
                'Tarım Makineleri' => ['Traktör', 'Toprak İşleme', 'Hasat & Harman', 'Bitki Bakım', 'Ekim & Dikim', 'Gübreleme', 'Sulama', 'Hayvancılık', 'Taşıma', 'Ataşman & Yedek Parça'],
                'Sanayi' => ['Endüstri Makineleri', 'Endüstriyel Mutfak', 'Endüstriyel Mobilya', 'Endüstriyel Temizlik', 'Endüstriyel Hırdavat', 'Taşıma & İstifleme', 'Kompresör', 'Raf & Ürün Teşhir', 'Çadır, Tente & Kepenk', 'Konteyner & Kabin', 'Koruma ve Sığınak Sistemleri'],
                'Elektrik & Enerji' => ['Jeneratör', 'Elektrik & Elektronik', 'Akaryakıt Ürünleri', 'Basınçlı Kaplar', 'Güneş Paneli', 'Rüzgar Türbini', 'Su Türbini', 'Buhar Türbini']
            ]
        ];

        // 4. SONSUZ DERİNLİĞİ OKUYAN "RECURSIVE" YAKIT MOTORU
        $this->createCategoryTree($kategoriAgaci);

        // 🚀 YENİ: MARKA VE MODELLERİ KÖPRÜYE BAĞLAYAN MOTORU ÇALIŞTIR
        $this->call([BrandModelSeeder::class]);

        $this->command->info('Efsanevi Kategori Ağacı ve Marka/Model Şovu Başarıyla Oluşturuldu! 🚀');
    }

    /**
     * Kendini tekrar ederek (Recursive) sonsuz derinlikteki dizileri veritabanına ekleyen zeka.
     */
    private function createCategoryTree(array $node, ?int $parentId = null): void 
    {
        foreach ($node as $key => $value) {
            if (is_array($value)) {
                $cat = Category::firstOrCreate([
                    'name' => trim($key),
                    'slug' => Str::slug(trim($key)) . ($parentId ? '-' . $parentId : ''),
                    'parent_id' => $parentId
                ]);
                $this->createCategoryTree($value, $cat->id);
            } else {
                Category::firstOrCreate([
                    'name' => trim($value),
                    'slug' => Str::slug(trim($value)) . ($parentId ? '-' . $parentId : ''),
                    'parent_id' => $parentId
                ]);
            }
        }
    }
}