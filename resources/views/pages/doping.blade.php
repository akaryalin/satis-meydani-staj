<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doping Hizmetleri - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-5xl mx-auto mt-12 mb-12 p-8 bg-white border border-[#d8dfea] rounded-lg shadow-sm">
        <div class="text-center mb-10 border-b pb-6">
            <h1 class="text-3xl font-black text-[#1d2a5b] mb-3">Doping Hizmetleri</h1>
            <p class="text-gray-600">İlanlarınızın binlerce kişi tarafından görüntülenmesini ister misiniz? İhtiyacınıza uygun doping paketini seçin, satışlarınızı hızlandırın!</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="border-2 border-yellow-400 rounded-xl overflow-hidden shadow-md relative hover:shadow-lg transition-shadow">
                <div class="absolute top-0 right-0 bg-yellow-400 text-yellow-900 text-[10px] font-black px-3 py-1 rounded-bl-lg">EN ÇOK TERCİH EDİLEN</div>
                <div class="bg-yellow-50 p-6 border-b border-yellow-200 text-center">
                    <i class="fas fa-star text-4xl text-yellow-500 mb-3"></i>
                    <h3 class="font-black text-2xl text-yellow-800">Vitrin Dopingi</h3>
                    <div class="text-4xl font-black text-[#d00] mt-3">100 TL <span class="text-sm text-gray-500 font-normal">/ hafta</span></div>
                </div>
                <div class="p-6 bg-white">
                    <ul class="space-y-3 text-sm text-gray-700 font-medium">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> İlanınız ana sayfada en üstte sergilenir.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Özel "Meydanın Yıldızı" rozeti alır.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Arama sonuçlarında sarı arka planla dikkat çeker.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Normal ilanlara göre 10 kata kadar daha fazla tıklanır.</li>
                    </ul>
                </div>
            </div>

            <div class="border border-blue-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <div class="bg-blue-50 p-6 border-b border-blue-100 text-center">
                    <i class="fas fa-arrow-up text-4xl text-blue-500 mb-3"></i>
                    <h3 class="font-black text-2xl text-blue-800">Üste Taşı</h3>
                    <div class="text-4xl font-black text-[#d00] mt-3">50 TL <span class="text-sm text-gray-500 font-normal">/ işlem</span></div>
                </div>
                <div class="p-6 bg-white">
                    <ul class="space-y-3 text-sm text-gray-700 font-medium">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> İlanınızın tarihini bugüne günceller.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Kategori sıralamasında tekrar en başa yerleşirsiniz.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Zamanla alt sıralara düşen ilanları canlandırır.</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Acil satışlar için anlık etki yaratır.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @include('footer')

</body>
</html>