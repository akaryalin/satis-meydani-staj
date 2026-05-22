<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurumsal Paketler - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#edf0f5] font-sans pb-20">

    @include('navbar')

    <div class="max-w-6xl mx-auto mt-12 px-4">
        
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-black text-[#1d2a5b] tracking-tight">İşinizi Büyütmenin Tam Zamanı</h1>
            <p class="text-gray-500 mt-3 text-sm md:text-base max-w-2xl mx-auto">Satış Meydanı kurumsal mağaza ayrıcalıklarıyla yüz binlerce potansiyel müşteriye ulaşın. İhtiyacınıza en uygun paketi seçerek hemen satışa başlayın.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            
            {{-- BRONZ PAKET --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 hover:shadow-lg transition-shadow relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-amber-600"></div>
                <h3 class="text-xl font-black text-gray-800">Bronz Mağaza</h3>
                <p class="text-sm text-gray-500 mt-1">Küçük işletmeler ve yeni başlayanlar için ideal.</p>
                
                <div class="my-6">
                    <span class="text-4xl font-black text-[#1d2a5b]">500₺</span>
                    <span class="text-sm text-gray-400 font-bold">/ Ay</span>
                </div>

                <ul class="space-y-4 text-sm text-gray-600 mb-8">
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <b>50 Adet</b> Aylık İlan Limiti
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Kurumsal Mağaza Profili
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Standart Arama Sıralaması
                    </li>
                    <li class="flex items-center gap-2 opacity-40">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Ücretsiz Doping Hakkı Yok
                    </li>
                </ul>

                <a href="{{ route('subscription.initialize', ['plan' => 'bronz']) }}" class="block w-full py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-800 text-center font-bold rounded transition">
                    Bronz Planı Seç
                </a>
            </div>

            {{-- GÜMÜŞ PAKET (VİTRİN) --}}
            <div class="bg-[#1d2a5b] rounded-xl shadow-xl border border-[#3B5999] p-8 transform md:scale-105 relative overflow-hidden z-10">
                <div class="absolute top-4 right-[-35px] bg-yellow-400 text-yellow-900 text-[10px] font-black py-1 px-10 rotate-45 tracking-widest shadow-sm">
                    EN POPÜLER
                </div>
                
                <h3 class="text-xl font-black text-white">Gümüş Mağaza</h3>
                <p class="text-sm text-blue-200 mt-1">İşini büyütmek isteyen orta ölçekli firmalar için.</p>
                
                <div class="my-6">
                    <span class="text-4xl font-black text-white">1000₺</span>
                    <span class="text-sm text-blue-300 font-bold">/ Ay</span>
                </div>

                <ul class="space-y-4 text-sm text-blue-100 mb-8">
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <b>250 Adet</b> Aylık İlan Limiti
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Gelişmiş Kurumsal Profil
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Aramalarda Üst Sıra Önceliği
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Aylık 2 Adet Ücretsiz Doping
                    </li>
                </ul>

                <a href="{{ route('subscription.initialize', ['plan' => 'gumus']) }}" class="block w-full py-3 px-4 bg-yellow-400 hover:bg-yellow-500 text-yellow-900 text-center font-bold rounded transition shadow-md">
                    Gümüş Planı Seç
                </a>
            </div>

            {{-- ALTIN PAKET --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 hover:shadow-lg transition-shadow relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-yellow-500"></div>
                <h3 class="text-xl font-black text-gray-800">Altın Mağaza</h3>
                <p class="text-sm text-gray-500 mt-1">Sınır tanımayan, en yüksek hacimli satışlar için.</p>
                
                <div class="my-6">
                    <span class="text-4xl font-black text-[#1d2a5b]">2500₺</span>
                    <span class="text-sm text-gray-400 font-bold">/ Ay</span>
                </div>

                <ul class="space-y-4 text-sm text-gray-600 mb-8">
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <b>Sınırsız</b> İlan Yükleme
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Ana Sayfa Vitrin Ayrıcalığı
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Aylık 10 Adet Ücretsiz Doping
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Özel Müşteri Temsilcisi
                    </li>
                </ul>

                <a href="{{ route('subscription.initialize', ['plan' => 'altin']) }}" class="block w-full py-3 px-4 bg-[#3B5999] hover:bg-[#2d4373] text-white text-center font-bold rounded transition shadow-sm">
                    Altın Planı Seç
                </a>
            </div>

        </div>
        
        <div class="mt-8 text-center text-[11px] text-gray-400 flex items-center justify-center gap-2">
            🔒 Tüm ödemeler İyzico 3D Secure altyapısıyla güvence altındadır. İstediğiniz zaman iptal edebilirsiniz.
        </div>
    </div>

</body>
</html>