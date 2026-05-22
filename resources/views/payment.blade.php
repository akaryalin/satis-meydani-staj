<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Güvenli Ödeme | Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* İyzico'nun kendi iç boşluklarını sıfırlamak için ufak bir dokunuş */
        #iyzipay-checkout-form { width: 100% !important; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-sans antialiased text-gray-800">

<header class="bg-gradient-to-r from-[#3B5999] to-[#2d4373] text-white shadow-md py-4">
    <div class="container mx-auto px-4 max-w-5xl flex items-center justify-between">
        <h1 class="text-2xl font-black tracking-tight">satışmeydanı</h1>
        <div class="flex items-center gap-2 text-xs md:text-sm font-medium bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
            <i class="fas fa-lock text-green-400"></i> %100 Güvenli Ödeme
        </div>
    </div>
</header>

<main class="container mx-auto px-4 py-8 md:py-12 max-w-5xl">
    <div class="flex flex-col md:flex-row gap-8">
        
        {{-- SOL İÇERİK: SİPARİŞ ÖZETİ (DİNAMİK HALE GETİRİLDİ) --}}
        <div class="w-full md:w-1/3">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sticky top-6">
                <h2 class="text-lg font-bold border-b border-gray-100 pb-4 mb-5 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-[#3B5999]"></i> Sipariş Özeti
                </h2>
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-50 to-indigo-50 text-[#3B5999] rounded-xl flex items-center justify-center text-xl shadow-inner border border-blue-100">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div>
                        {{-- Dinamik Paket Adı --}}
                        <h3 class="font-bold text-gray-800 text-sm">{{ $packageName ?? 'Anasayfa Vitrin Dopingi' }}</h3>
                        {{-- Dinamik Paket Açıklaması --}}
                        <p class="text-xs text-gray-500 mt-1">{{ $packageDescription ?? 'İlanınızı binlerce kişi görsün.' }}</p>
                    </div>
                </div>

                <div class="space-y-3 text-sm text-gray-600 mb-6">
                    <div class="flex justify-between">
                        <span>Ara Toplam</span>
                        {{-- Dinamik Fiyat --}}
                        <span class="font-medium">{{ $packagePrice ?? '100.00 TL' }}</span>
                    </div>
                    <div class="flex justify-between text-green-600">
                        <span>İndirim</span>
                        <span class="font-medium">0.00 TL</span>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-5 flex justify-between items-center mb-6">
                    <span class="font-bold text-gray-800">Ödenecek Tutar</span>
                    {{-- Dinamik Net Tutar --}}
                    <span class="text-2xl font-black text-[#3B5999]">{{ $packagePrice ?? '100.00 TL' }}</span>
                </div>

                <div class="bg-blue-50/50 rounded-xl p-4 text-[11px] text-gray-500 flex gap-3 border border-blue-100/50">
                    <i class="fas fa-shield-alt text-2xl text-blue-300 mt-0.5"></i>
                    <p class="leading-relaxed">Ödeme işlemleriniz <b>iyzico</b> güvencesiyle 256-bit SSL sertifikası kullanılarak şifrelenmektedir. Kart bilgileriniz sistemimizde saklanmaz.</p>
                </div>
            </div>
        </div>

        {{-- SAĞ İÇERİK: İYZİCO KART FORMU --}}
        <div class="w-full md:w-2/3">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-2 md:p-6 min-h-[500px] relative overflow-hidden">
                
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-[#3B5999]"></div>
                
                <h2 class="text-lg font-bold mb-4 px-4 pt-2 text-gray-800 hidden md:block">Kart Bilgileri</h2>
                
                <div id="iyzipay-checkout-form" class="responsive w-full"></div>
                
                {!! $paymentContent !!}

            </div>
        </div>

    </div>
</main>

</body>
</html>