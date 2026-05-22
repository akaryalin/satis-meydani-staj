<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paylaşılan İlan Koleksiyonu - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .ad-card { border: 1px solid #dfe3ee; background: white; padding: 5px; transition: box-shadow 0.2s; text-align: center; }
        .ad-card:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-color: #9daccb; }
        .ad-image { width: 100%; height: 160px; object-fit: cover; border: 1px solid #eee; margin-bottom: 5px; }
        .ad-title { color: #3b5998; font-size: 13px; font-weight: bold; line-height: 1.3; height: 34px; overflow: hidden; display: block; text-decoration: none; margin-bottom: 2px; }
        .ad-price { color: #d00; font-weight: bold; font-size: 15px; }
    </style>
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    @include('navbar')

    <div class="max-w-5xl mx-auto mt-10">
        
        <div class="bg-white rounded-lg shadow-sm border border-[#d8dfea] p-8 text-center mb-8">
            <div class="text-5xl mb-4">🎁</div>
            <h1 class="text-2xl font-black text-[#1d2a5b] mb-2">Arkadaşınızın Paylaştığı Koleksiyon</h1>
            <p class="text-gray-500 text-sm">Bu sayfada, bir Satış Meydanı kullanıcısının sizinle incelemeniz için paylaştığı seçili ilanlar bulunmaktadır.</p>
        </div>

        @if($listings->isEmpty())
            <div class="text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
                <div class="text-4xl mb-3">😔</div>
                <div class="text-gray-500 font-bold">Bu koleksiyondaki ilanlar yayından kaldırılmış veya satılmış olabilir.</div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($listings as $listing)
                    <div class="ad-card rounded">
                        <a href="{{ route('listings.show', $listing->slug) }}" class="no-underline group block">
                            @if($listing->image)
                                <img src="{{ asset('storage/' . $listing->image) }}" class="ad-image rounded-sm">
                            @else
                                <div class="ad-image bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xs rounded-sm">Resim Yok</div>
                            @endif
                            <div class="ad-title">{{ $listing->title }}</div>
                            <div class="text-[#888] text-[11px] mb-2">{{ $listing->location }}</div>
                            <div class="ad-price">{{ number_format($listing->price, 0, ',', '.') }} TL</div>
                            <div class="mt-2 bg-[#f7f9fc] border border-[#d8dfea] text-[#3b5998] py-1.5 text-xs font-bold rounded-sm group-hover:bg-[#3b5998] group-hover:text-white transition">İlanı İncele</div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</body>
</html>