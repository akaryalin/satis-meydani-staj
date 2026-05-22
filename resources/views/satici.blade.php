<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Kurumsalsa Firma adını, değilse Kendi adını title'a yazdırıyoruz --}}
    <title>{{ ($seller->account_type === 'corporate' ? $seller->company_name : $seller->name) }} İlanları - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans pb-10">

    @include('navbar')

    <div class="max-w-6xl mx-auto mt-8 px-4">
        
        {{-- AKILLI VİTRİN KARTI: Kurumsal ve Bireysel Ayrımı --}}
        @if(isset($seller->account_type) && $seller->account_type === 'corporate')
            
            {{-- 🏢 KURUMSAL MAĞAZA VİTRİNİ --}}
            <div class="bg-white rounded-lg shadow-sm border-2 border-[#1d2a5b] p-6 mb-8 mt-4 relative overflow-hidden">
                {{-- Üst Şerit --}}
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-[#1d2a5b] to-[#3b5998]"></div>
                
                <div class="flex flex-col md:flex-row items-center gap-6">
                    {{-- Kurumsal Logo (Karemsi, daha resmi bir görünüm) --}}
                    <div class="w-24 h-24 bg-[#1d2a5b] rounded-xl flex shrink-0 items-center justify-center text-white text-4xl font-bold shadow-md border border-gray-100">
                        {{ strtoupper(substr($seller->company_name ?? $seller->name, 0, 1)) }}
                    </div>
                    
                    {{-- Kurumsal Mağaza Bilgileri --}}
                    <div class="text-center md:text-left flex-1">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-1">
                            <h1 class="text-3xl font-black text-[#1d2a5b]">{{ $seller->company_name ?? $seller->name }}</h1>
                            {{-- Mavi Tik Rozeti --}}
                            <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15l-5-5 1.41-1.41L11 14.17l7.59-7.59L20 8l-9 9z"/></svg>
                        </div>
                        <p class="text-gray-500 mb-3 font-medium">Yetkili: <span class="text-gray-800">{{ $seller->name }}</span> • Üyelik: {{ $seller->created_at->format('Y') }}</p>
                        
                        <span class="inline-flex items-center gap-1 text-blue-900 bg-blue-50 border border-blue-200 px-3 py-1 rounded-sm text-sm font-bold shadow-sm">
                            🏢 Onaylı Kurumsal Mağaza
                        </span>
                    </div>
                    
                    {{-- Kurumsal İstatistik Kutusu --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center min-w-[120px] shadow-sm w-full md:w-auto mt-4 md:mt-0">
                        <div class="text-3xl font-black text-[#1d2a5b]">{{ $listings->count() }}</div>
                        <div class="text-xs text-gray-500 font-bold uppercase mt-1">Aktif İlan</div>
                    </div>
                </div>
            </div>

        @else

            {{-- 👤 STANDART BİREYSEL SATICI KARTI (Senin Orijinal Tasarımın) --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8 mt-4">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    
                    {{-- Profil Resmi --}}
                    <div class="w-24 h-24 bg-blue-800 rounded-full flex shrink-0 items-center justify-center text-white text-4xl font-bold shadow-md">
                        {{ strtoupper(substr($seller->name, 0, 1)) }}
                    </div>
                    
                    {{-- Satıcı Bilgileri --}}
                    <div class="text-center md:text-left flex-1">
                        <h1 class="text-3xl font-bold text-blue-900 mb-1">{{ $seller->name }}</h1>
                        <p class="text-gray-500 mb-3 font-medium">Satış Meydanı Üyesi (Kayıt: {{ $seller->created_at->format('Y') }})</p>
                        
                        <span class="inline-flex items-center gap-1 text-green-700 bg-green-50 border border-green-200 px-3 py-1 rounded-full text-sm font-bold">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Onaylı Satıcı
                        </span>
                    </div>
                    
                    {{-- İstatistik Kutusu --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center min-w-[120px] shadow-sm w-full md:w-auto mt-4 md:mt-0">
                        <div class="text-3xl font-black text-blue-800">{{ $listings->count() }}</div>
                        <div class="text-xs text-gray-500 font-bold uppercase mt-1">Aktif İlan</div>
                    </div>

                </div>
            </div>

        @endif

        {{-- İlanlar Başlığı --}}
        <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-3">
            <h2 class="text-xl font-bold text-blue-900">Satışta Olan İlanlar</h2>
        </div>
        
        {{-- İlan Izgarası --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($listings as $listing)
                <a href="{{ route('listings.show', $listing->slug ?? $listing->id) }}" class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 block group">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        <img src="{{ $listing->image ? asset('storage/' . $listing->image) : 'https://via.placeholder.com/300x200?text=Resim+Yok' }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 line-clamp-2 text-sm mb-3 group-hover:text-blue-700 transition">{{ $listing->title }}</h3>
                        <p class="text-blue-800 font-black text-lg">{{ number_format($listing->price, 0, ',', '.') }} TL</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white p-10 rounded-xl border border-dashed border-gray-300 flex flex-col items-center justify-center text-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    <h3 class="text-lg font-bold text-gray-700 mb-1">Henüz İlan Yok</h3>
                    <p class="text-gray-500 text-sm">Satıcının şu an yayında olan aktif bir ilanı bulunmuyor.</p>
                </div>
            @endforelse
        </div>

    </div>

</body>
</html>