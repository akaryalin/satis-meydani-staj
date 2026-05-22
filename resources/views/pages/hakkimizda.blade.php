<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-4xl mx-auto mt-12 mb-12 p-8 bg-white border border-[#d8dfea] rounded-lg shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b pb-4">
            <div class="w-10 h-10 bg-[#3B5999] text-white flex items-center justify-center rounded-full text-xl"><i class="fas fa-info-circle"></i></div>
            <h1 class="text-3xl font-black text-[#1d2a5b]">Hakkımızda</h1>
        </div>
        
        <div class="text-gray-700 space-y-5 text-[15px] leading-relaxed">
            <p>
                <strong>Satış Meydanı</strong>, yerel ticaretin gücünü dijital dünyaya taşıyan yenilikçi bir pazar yeri platformudur. Akhisar ve çevresi başta olmak üzere, alıcılar ile satıcıları güvenli, hızlı ve kolay bir arayüzde buluşturmayı hedefliyoruz.
            </p>
            <p>
                Vizyonumuz, yerel esnafın, KOBİ'lerin ve bireysel satıcıların ürünlerini en geniş kitlelere ulaştırırken, alıcıların da aradıkları ürünlere ve hizmetlere en kısa sürede, en şeffaf yoldan ulaşmasını sağlamaktır. Teknoloji ile geleneksel ticareti harmanlayarak, herkes için kazançlı bir ekosistem yaratıyoruz.
            </p>
            <div class="bg-blue-50 border-l-4 border-[#3B5999] p-4 rounded text-[#1d2a5b] font-medium">
                Bizi diğerlerinden ayıran en önemli özelliğimiz, tamamen kullanıcı odaklı, adil ve topluluk tabanlı bir pazar yeri anlayışına sahip olmamızdır.
            </div>
        </div>
    </div>

    @include('footer')

</body>
</html>