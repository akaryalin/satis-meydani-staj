<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-4xl mx-auto mt-12 mb-12 p-8 bg-white border border-[#d8dfea] rounded-lg shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b pb-4">
            <div class="w-10 h-10 bg-[#3B5999] text-white flex items-center justify-center rounded-full text-xl"><i class="fas fa-headset"></i></div>
            <h1 class="text-3xl font-black text-[#1d2a5b]">İletişim</h1>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
            <div class="space-y-4 text-gray-700">
                <p class="leading-relaxed text-[15px]">
                    Her türlü soru, görüş, iş birliği ve önerileriniz için müşteri hizmetlerimizle iletişime geçebilirsiniz. Ekibimiz size en kısa sürede dönüş yapacaktır.
                </p>
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 shadow-inner">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-white border border-gray-300 rounded flex items-center justify-center text-[#3B5999]"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 font-bold uppercase">E-Posta</div>
                            <div class="font-semibold text-gray-800">destek@satismeydani.com</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-white border border-gray-300 rounded flex items-center justify-center text-[#3B5999]"><i class="fas fa-phone"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 font-bold uppercase">Telefon</div>
                            <div class="font-semibold text-gray-800">0236 000 00 00</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white border border-gray-300 rounded flex items-center justify-center text-[#3B5999]"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <div class="text-xs text-gray-500 font-bold uppercase">Merkez Ofis</div>
                            <div class="font-semibold text-gray-800">Akhisar / Manisa</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <div class="bg-gradient-to-br from-[#1d2a5b] to-[#3b5998] p-6 rounded-lg shadow-md text-white h-full flex flex-col justify-center text-center">
                    <i class="fas fa-life-ring text-5xl mb-4 text-blue-200"></i>
                    <h3 class="text-xl font-bold mb-2">Hızlı Destek</h3>
                    <p class="text-sm text-blue-100 mb-6">Sağ alt köşede bulunan Akıllı Asistanımızı kullanarak anında yardım alabilir veya canlı müşteri temsilcimize bağlanabilirsiniz.</p>
                </div>
            </div>
        </div>
    </div>

    @include('footer')

</body>
</html>