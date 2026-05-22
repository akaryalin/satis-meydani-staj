<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanım Koşulları - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-4xl mx-auto mt-12 mb-12 p-8 bg-white border border-[#d8dfea] rounded-lg shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b pb-4">
            <div class="w-10 h-10 bg-gray-600 text-white flex items-center justify-center rounded-full text-xl"><i class="fas fa-file-contract"></i></div>
            <h1 class="text-3xl font-black text-[#1d2a5b]">Kullanım Koşulları</h1>
        </div>
        
        <div class="text-gray-700 space-y-5 text-sm leading-relaxed">
            <p>Satış Meydanı platformunu ziyaret ederek veya üye olarak aşağıdaki şartları kabul etmiş sayılırsınız:</p>
            
            <div>
                <h4 class="font-bold text-gray-900 mb-1">1. İlan İçeriği ve Yükümlülükler</h4>
                <p>Kullanıcılar, siteye ekledikleri tüm ilan içeriklerinden (fotoğraf, açıklama, fiyat) bizzat sorumludur. İlanların yasalara uygun, gerçeği yansıtan ve dürüst kurallar çerçevesinde olması zorunludur. Yanıltıcı bilgi vermek platformdan uzaklaştırılma sebebidir.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">2. Platformun Sorumluluk Reddi</h4>
                <p>Satış Meydanı, yer sağlayıcı konumundadır ve kullanıcılar arasındaki satış, teslimat veya ödeme işlemlerinde taraf değildir. Gerçekleşen ticari faaliyetlerden doğabilecek anlaşmazlık, hasar veya maddi kayıplardan platformumuz sorumlu tutulamaz.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">3. Yasaklı Ürünler ve İlanlar</h4>
                <p>Türkiye Cumhuriyeti yasalarına aykırı olan, kaçak, çalıntı, telif hakkı ihlali içeren, reçeteli ilaçlar, ateşli silahlar veya genel ahlaka aykırı hiçbir ürünün platformumuzda listelenmesine izin verilmez.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">4. Gizlilik ve Veri Güvenliği</h4>
                <p>Kullanıcı bilgileriniz 6698 sayılı KVKK kapsamında korunmaktadır. İlan yayınlama haricinde hiçbir kişisel veriniz üçüncü şahıs veya kurumlarla izinsiz olarak paylaşılmaz.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">5. Değişiklik Hakkı</h4>
                <p>Satış Meydanı yönetimi, site politikalarını, doping fiyatlarını veya kullanım koşullarını önceden haber vermeksizin dilediği zaman değiştirme ve güncelleme hakkını saklı tutar.</p>
            </div>
        </div>
    </div>

    @include('footer')

</body>
</html>