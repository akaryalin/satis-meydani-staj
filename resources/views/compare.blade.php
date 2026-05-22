<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>İlan Karşılaştırma - SATIŞ MEYDANI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { background-color: #f3f4f6; font-family: sans-serif; } </style>
</head>
<body class="pb-10">

    @include('navbar')

    <div class="max-w-6xl mx-auto mt-8 bg-white p-8 border border-gray-200 shadow-sm rounded-sm">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-3xl font-bold text-[#1d2a5b]">⚖️ İlan Karşılaştırma</h1>
            <a href="/" class="text-sm font-bold text-[#3b5998] hover:underline">← İlanlara Dön</a>
        </div>

        @if($listings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="p-4 border border-gray-200 bg-gray-50 w-1/4 font-bold text-gray-700">Özellikler</th>
                            @foreach($listings as $item)
                                <th class="p-4 border border-gray-200 w-1/4 text-center align-top relative">
                                    {{-- Listeden Çıkar Butonu --}}
                                    <form action="{{ route('compare.remove') }}" method="POST" class="absolute top-2 right-2">
                                        @csrf
                                        <input type="hidden" name="listing_id" value="{{ $item->id }}">
                                        <button type="submit" class="text-red-500 hover:bg-red-50 p-1 rounded-full text-xs font-bold transition" title="Listeden Çıkar">❌</button>
                                    </form>
                                    
                                    {{-- Resim ve Başlık --}}
                                    <div class="h-32 bg-gray-100 flex items-center justify-center rounded overflow-hidden mb-3 border border-gray-200">
                                        @php $yol = $item->image ? str_replace('public/', '', $item->image) : 'default.jpg'; @endphp
                                        <img src="{{ asset('storage/' . $yol) }}" class="max-h-full object-contain">
                                    </div>
                                    <a href="{{ route('listings.show', $item->id) }}" class="text-[#3b5998] font-bold text-sm hover:underline line-clamp-2">{{ $item->title }}</a>
                                </th>
                            @endforeach
                            
                            {{-- Boş Sütunları Doldur (Eğer 2 ilan varsa 3. kolon boş kalsın) --}}
                            @for($i = $listings->count(); $i < 3; $i++)
                                <th class="p-4 border border-gray-200 w-1/4 bg-gray-50 text-center text-gray-400 border-dashed">
                                    <div class="text-2xl mb-2">➕</div>
                                    <div class="text-xs font-bold">İlan Ekle</div>
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Fiyat Satırı --}}
                        <tr>
                            <td class="p-4 border border-gray-200 font-bold bg-gray-50 text-gray-700">Fiyat</td>
                            @foreach($listings as $item)
                                <td class="p-4 border border-gray-200 text-center font-black text-xl text-[#dc2626]">{{ number_format($item->price, 0, ',', '.') }} TL</td>
                            @endforeach
                            @for($i = $listings->count(); $i < 3; $i++) <td class="border border-gray-200 bg-gray-50 border-dashed"></td> @endfor
                        </tr>

                        {{-- Konum Satırı --}}
                        <tr>
                            <td class="p-4 border border-gray-200 font-bold bg-gray-50 text-gray-700">Konum</td>
                            @foreach($listings as $item)
                                <td class="p-4 border border-gray-200 text-center text-sm font-semibold text-gray-600">📍 {{ $item->location }}</td>
                            @endforeach
                            @for($i = $listings->count(); $i < 3; $i++) <td class="border border-gray-200 bg-gray-50 border-dashed"></td> @endfor
                        </tr>
                        
                        {{-- İlan Tarihi --}}
                        <tr>
                            <td class="p-4 border border-gray-200 font-bold bg-gray-50 text-gray-700">İlan Tarihi</td>
                            @foreach($listings as $item)
                                <td class="p-4 border border-gray-200 text-center text-sm">{{ $item->created_at->format('d.m.Y') }}</td>
                            @endforeach
                            @for($i = $listings->count(); $i < 3; $i++) <td class="border border-gray-200 bg-gray-50 border-dashed"></td> @endfor
                        </tr>

                        {{-- DİNAMİK ÖZELLİKLER BÖLÜMÜ --}}
                        @php
                            // 1. Tüm İlanların Özellik (Key) İsimlerini Topla
                            $allKeys = [];
                            foreach($listings as $item) {
                                if(!empty($item->details) && is_array($item->details)) {
                                    foreach(array_keys($item->details) as $key) {
                                        if(!in_array($key, $allKeys)) {
                                            $allKeys[] = $key;
                                        }
                                    }
                                }
                            }
                        @endphp

                        {{-- 2. Toplanan Her Bir Özellik İçin Yeni Bir Satır Oluştur --}}
                        @if(count($allKeys) > 0)
                            <tr>
                                <td colspan="4" class="p-4 border border-gray-200 font-extrabold bg-[#1d2a5b] text-white uppercase tracking-wider text-sm text-center">
                                    Daha Fazla Özellik
                                </td>
                            </tr>
                            
                            @foreach($allKeys as $key)
                                <tr class="hover:bg-gray-50 transition">
                                    {{-- Özellik Adı (Sol Kolon) --}}
                                    <td class="p-4 border border-gray-200 font-bold bg-gray-50 text-gray-700 capitalize w-1/4">
                                        {{ str_replace('_', ' ', $key) }}
                                    </td>
                                    
                                    {{-- Her İlanın O Özelliğe Verdiği Cevap --}}
                                    @foreach($listings as $item)
                                        <td class="p-4 border border-gray-200 text-center text-sm w-1/4">
                                            @php
                                                // Eğer o ilanda bu özellik varsa yazdır, yoksa "Belirtilmemiş" yaz.
                                                $deger = isset($item->details[$key]) ? $item->details[$key] : '-';
                                            @endphp
                                            <span class="{{ $deger !== '-' ? 'font-semibold text-gray-900' : 'text-gray-400 italic' }}">
                                                {{ $deger }}
                                            </span>
                                        </td>
                                    @endforeach
                                    
                                    {{-- Boş Kolon Doldurucu --}}
                                    @for($i = $listings->count(); $i < 3; $i++)
                                        <td class="border border-gray-200 bg-gray-50 border-dashed w-1/4"></td>
                                    @endfor
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
        @else
            {{-- Seçili İlan Yoksa Boş Ekran (Empty State) --}}
            <div class="text-center py-16">
                <div class="text-6xl mb-4">⚖️</div>
                <h2 class="text-2xl font-bold text-gray-700 mb-2">Karşılaştırılacak İlan Yok</h2>
                <p class="text-gray-500 mb-6">Henüz karşılaştırma listenize bir ilan eklemediniz. İlan detay sayfalarından ilgilendiğiniz ilanları seçebilirsiniz.</p>
                <a href="/" class="bg-[#1d2a5b] text-white px-6 py-3 rounded-sm font-bold shadow hover:bg-blue-800 transition">İlanlara Göz At</a>
            </div>
        @endif
    </div>

</body>
</html>