<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\Category;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class FakeListingSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('tr_TR');

        $userId = User::first()->id ?? 1;
        
        $emlakCategory = Category::where('name', 'like', '%Emlak%')->first() ?? Category::first();
        $vasitaCategory = Category::where('name', 'like', '%Vasıta%')->orWhere('name', 'like', '%Vasita%')->first() ?? Category::skip(1)->first() ?? Category::first();
        $digerCategory = Category::where('name', 'not like', '%Emlak%')->where('name', 'not like', '%Vasıta%')->first() ?? Category::first();

        // 🌍 TÜRKİYE'NİN DÖRT BİR YANINA DAĞILMIŞ LOKASYON HAVUZU
        $locations = [
            ['il' => 'İstanbul', 'ilce' => 'Kadıköy'], ['il' => 'İstanbul', 'ilce' => 'Beşiktaş'], ['il' => 'İstanbul', 'ilce' => 'Şişli'], ['il' => 'İstanbul', 'ilce' => 'Pendik'],
            ['il' => 'Ankara', 'ilce' => 'Çankaya'], ['il' => 'Ankara', 'ilce' => 'Yenimahalle'], ['il' => 'Ankara', 'ilce' => 'Keçiören'],
            ['il' => 'İzmir', 'ilce' => 'Karşıyaka'], ['il' => 'İzmir', 'ilce' => 'Bornova'], ['il' => 'İzmir', 'ilce' => 'Buca'],
            ['il' => 'Bursa', 'ilce' => 'Nilüfer'], ['il' => 'Antalya', 'ilce' => 'Muratpaşa'], ['il' => 'Antalya', 'ilce' => 'Alanya'],
            ['il' => 'Denizli', 'ilce' => 'Pamukkale'], ['il' => 'Denizli', 'ilce' => 'Merkezefendi'], ['il' => 'Denizli', 'ilce' => 'Çivril'],
            ['il' => 'Manisa', 'ilce' => 'Akhisar'], ['il' => 'Manisa', 'ilce' => 'Yunusemre'], ['il' => 'Manisa', 'ilce' => 'Turgutlu'],
            ['il' => 'Adana', 'ilce' => 'Çukurova'], ['il' => 'Gaziantep', 'ilce' => 'Şahinbey'], ['il' => 'Konya', 'ilce' => 'Selçuklu'],
            ['il' => 'Trabzon', 'ilce' => 'Ortahisar'], ['il' => 'Samsun', 'ilce' => 'Atakum'], ['il' => 'Erzurum', 'ilce' => 'Yakutiye'],
            ['il' => 'Diyarbakır', 'ilce' => 'Kayapınar'], ['il' => 'Eskişehir', 'ilce' => 'Tepebaşı'], ['il' => 'Muğla', 'ilce' => 'Bodrum']
        ];

        $emlakImages = [
            'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=600',
            'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=600',
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=600',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600'
        ];

        $vasitaImages = [
            'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=600',
            'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=600',
            'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=600',
            'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600'
        ];

        $digerImages = [
            'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600',
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600',
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600'
        ];

        $emlakTitles = ['Satılık Havuzlu Lüks Villa', 'Metroya Yakın Masrafsız 3+1', 'Merkezi Konumda Yatırımlık Daire', 'Kiralık Geniş Ofis Katı', 'Manzaralı Dubleks Rezidans'];
        $vasitaTitles = ['Sahibinden Temiz Garaj Arabası', 'Düşük Kilometreli Yakıt Cimrisi', 'Bakımları Tam Yetkili Servisli', 'Hatasız Boyasız Takaslık Otomobil', 'Doktordan Temiz Aile Aracı'];
        $digerTitles = ['Sıfır Ayarında Oyuncu Bilgisayarı', 'Az Kullanılmış Kablosuz Kulaklık', 'İhtiyaçtan Satılık Akıllı Saat', 'Kutulu Faturalı Temiz Lens'];

        // 📝 MANTIKLI VE GERÇEKÇİ İLAN AÇIKLAMALARI
        $emlakDesc = [
            "Merkezi konumda, toplu taşımaya ve marketlere yürüme mesafesinde. İçi tamamen yenilenmiş, masrafsız ve kullanıma hazırdır. Krediye uygun olup, cüzi bir pazarlık payı mevcuttur. Detaylı bilgi ve sunum için iletişime geçebilirsiniz.",
            "Sakin ve nezih bir mahallede, geniş balkonlu, önü açık ve ferah. Isı ve ses yalıtımı yapılmış, aile binasındadır. Acil satılık olduğu için fiyat uygun tutulmuştur. Alıcısına şimdiden hayırlı olsun.",
            "Lüks site içerisinde, 7/24 güvenlikli, otoparklı, yüzme havuzlu ve sosyal alanlara sahip elit bir yaşam alanı. Ankastre set ve klimalar fiyata dahildir. Randevu ile gösterilmektedir."
        ];

        $vasitaDesc = [
            "Sahibinden, hatasız, boyasız ve değişensiz. Araç kapalı garajda muhafaza edilmiştir. Tüm periyodik bakımları zamanında yetkili servisinde yapılmıştır. İçerisinde sigara içilmemiştir, koltuklarında yanık yırtık yoktur.",
            "Yakıt cimrisi, tam bir aile aracı. Motor ve yürüyen aksamında hiçbir sorun yoktur, istenilen ustaya veya ekspertize gösterilebilir. Sadece sol çamurlukta lokal boya vardır, harici hatasızdır. Tramer kaydı yoktur.",
            "İlk sahibinden, doktor kullanımı tertemiz araç. KM'si uzun yolda yapılmıştır. Ağır bakımları triger seti dahil geçen ay yenilenmiştir. Al-sat yapanlar değil, binici olanlar arasın lütfen."
        ];

        $digerDesc = [
            "Sıfır ayarında, çok az kullanılmıştır. Kutusu, faturası ve tüm orijinal aksesuarları eksiksiz duruyor. 1.5 yıl daha Türkiye garantisi devam etmektedir. Model yükselteceğim için satıyorum.",
            "İhtiyaç fazlası olduğu için satılıktır. Herhangi bir çiziği, kırığı veya çalışmayan aksamı yoktur. Gözüm gibi baktım, sıfırından farksızdır. Kargo ile güvenli bir şekilde Türkiye'nin her yerine gönderebilirim."
        ];

        for ($i = 0; $i < 250; $i++) {
            $randomLoc = $locations[array_rand($locations)];
            $randChance = rand(1, 100);
            
            if ($randChance <= 40) {
                $categoryId = $emlakCategory->id ?? 1;
                $title = $emlakTitles[array_rand($emlakTitles)] . ' ' . rand(10, 99);
                $image = $emlakImages[array_rand($emlakImages)];
                $price = $faker->numberBetween(1500000, 12000000);
                $desc = $emlakDesc[array_rand($emlakDesc)];
            } elseif ($randChance <= 80) {
                $categoryId = $vasitaCategory->id ?? 2;
                $title = $vasitaTitles[array_rand($vasitaTitles)] . ' ' . rand(10, 99);
                $image = $vasitaImages[array_rand($vasitaImages)];
                $price = $faker->numberBetween(350000, 2500000);
                $desc = $vasitaDesc[array_rand($vasitaDesc)];
            } else {
                $categoryId = $digerCategory->id ?? 3;
                $title = $digerTitles[array_rand($digerTitles)];
                $image = $digerImages[array_rand($digerImages)];
                $price = $faker->numberBetween(500, 45000);
                $desc = $digerDesc[array_rand($digerDesc)];
            }

            Listing::create([
                'user_id' => $userId,
                'category_id' => $categoryId,
                'title' => $title,
                'slug' => Str::slug($title . '-' . rand(10000, 99999)),
                // 🚀 SONUNA [SAHTE] ETİKETİNİ EKLEDİK
                'description' => $desc . "\n\n📍 Konum: " . $randomLoc['ilce'] . ' / ' . $randomLoc['il'] . " [SAHTE]",
                'price' => $price,
                'location' => $randomLoc['il'] . ', ' . $randomLoc['ilce'], 
                'image' => $image,
                'status' => 'active',
                'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
                'updated_at' => now(),
            ]);
        }
    }
}