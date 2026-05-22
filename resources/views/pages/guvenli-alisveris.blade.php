<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Güvenli Alışveriş - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-4xl mx-auto mt-12 mb-12 p-8 bg-white border border-[#d8dfea] rounded-lg shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b pb-4">
            <div class="w-10 h-10 bg-green-600 text-white flex items-center justify-center rounded-full text-xl"><i class="fas fa-shield-alt"></i></div>
            <h1 class="text-3xl font-black text-[#1d2a5b]">Güvenli Alışveriş İpuçları</h1>
        </div>
        
        <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded mb-6 text-sm">
            Satış Meydanı'nda güvende kalmanız bizim için önemlidir. Mağduriyet yaşamamak için aşağıdaki kurallara lütfen dikkat edin.
        </div>

        <div class="space-y-6 text-gray-700">
            <div class="flex gap-4">
                <div class="w-10 h-10 shrink-0 bg-blue-100 text-[#3b5998] rounded flex items-center justify-center font-black text-lg">1</div>
                <div>
                    <h3 class="font-bold text-lg mb-1 text-[#1d2a5b]">Yüz Yüze Görüşün ve Ürünü Test Edin</h3>
                    <p class="text-sm">Alacağınız ürünü mutlaka görerek, deneyerek ve içinize sinerek teslim alın. Ortak ve kalabalık buluşma noktalarını tercih edin.</p>
                </div>
            </div>
            
            <div class="flex gap-4">
                <div class="w-10 h-10 shrink-0 bg-blue-100 text-[#3b5998] rounded flex items-center justify-center font-black text-lg">2</div>
                <div>
                    <h3 class="font-bold text-lg mb-1 text-[#1d2a5b]">Kesinlikle Ön Ödeme Yapmayın</h3>
                    <p class="text-sm">Satıcı sizden "kapora", "kargo ücreti" veya "ürünü ayırtmak için" ön ödeme talep ediyorsa, ürünü teslim almadan kesinlikle para göndermeyin.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="w-10 h-10 shrink-0 bg-blue-100 text-[#3b5998] rounded flex items-center justify-center font-black text-lg">3</div>
                <div>
                    <h3 class="font-bold text-lg mb-1 text-[#1d2a5b]">Fiyatı Sorgulayın</h3>
                    <p class="text-sm">Eğer bir ürün piyasa değerinin mantıksız derecede altında satılıyorsa veya ilan açıklaması şüpheli duruyorsa, bu durumlara karşı daima temkinli yaklaşın.</p>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="w-10 h-10 shrink-0 bg-blue-100 text-[#3b5998] rounded flex items-center justify-center font-black text-lg">4</div>
                <div>
                    <h3 class="font-bold text-lg mb-1 text-[#1d2a5b]">Resmi Kanalları Kullanın</h3>
                    <p class="text-sm">İletişiminizi WhatsApp veya diğer platformlar yerine, anlaşmazlık durumunda kayıt altında olması için Satış Meydanı mesajlaşma sistemi üzerinden yürütmeye özen gösterin.</p>
                </div>
            </div>
        </div>
    </div>

    @include('footer')

</body>
</html>