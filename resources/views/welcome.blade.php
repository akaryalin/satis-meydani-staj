<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SATIŞ MEYDANI - Türkiye'nin İlan Sitesi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- 🚀 LEAFLET.JS HARİTA CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style>
        body { font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; background-color: #edf0f5; }
        
        /* SOL MENÜ */
        .sidebar-box { width: 220px; flex-shrink: 0; margin-right: 10px; user-select: none; }
        .main-cat-row { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e9e9e9; transition: background 0.2s; cursor: default; }
        .main-cat-row:hover { background-color: #eff2f7; }
        .main-cat-link { color: #3b5998; font-weight: bold; font-size: 13px; padding: 8px 6px; flex-grow: 1; text-decoration: none; }
        .main-cat-row:hover .main-cat-link { text-decoration: underline; }
        .arrow-btn { padding: 8px 10px; color: #888; font-size: 10px; transition: color 0.2s; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .arrow-btn:hover { color: #3b5998; background-color: #e4e9f2; }
        
        .sub-cat-container { background-color: #f7f9fc; padding: 5px 0; border-bottom: 1px solid #e9e9e9; }
        .sub-cat { color: #555; font-size: 12px; text-decoration: none; display: block; padding: 5px 0 5px 24px; }
        .sub-cat:hover { color: #3b5998; text-decoration: underline; }

        /* VİTRİN IZGARASI */
        .showcase-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .ad-card { border: 1px solid #dfe3ee; background: white; padding: 5px; cursor: pointer; transition: box-shadow 0.2s, border-color 0.2s; text-align: center; }
        .ad-card:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-color: #9daccb; }
        .ad-image { width: 100%; height: 120px; object-fit: cover; border: 1px solid #eee; margin-bottom: 5px; }
        .ad-title { color: #3b5998; font-size: 11px; font-weight: bold; line-height: 1.3; height: 30px; overflow: hidden; display: block; text-decoration: none; margin-bottom: 2px; }
        .ad-price { color: #d00; font-weight: bold; font-size: 12px; }
        
        /* ÖZEL SCROLLBAR */
        .custom-scroll { scrollbar-width: thin; }
        
        /* HARİTA Z-INDEX DÜZELTMESİ */
        .leaflet-container { z-index: 10; font-family: inherit; }
        .leaflet-popup-content-wrapper { border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .leaflet-popup-content { margin: 10px; }

        /* 🚀 VIP VİTRİN PARLAMA EFEKTİ */
        @keyframes vip-shine {
            0% { transform: translateX(-150%) skewX(-15deg); }
            20% { transform: translateX(200%) skewX(-15deg); }
            100% { transform: translateX(200%) skewX(-15deg); }
        }
        .vip-shine-effect {
            animation: vip-shine 4s infinite;
        }
    </style>
</head>
<body data-user-id="{{ Auth::id() ?? '' }}">

    @include('navbar')

    {{-- ARAMA ÇUBUĞU --}}
    <div class="w-[980px] mx-auto mt-4">
        <form action="/" method="GET" class="flex gap-0 border-2 border-[#3B5999] bg-white" onsubmit="return cleanEmptyInputs(this)">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kelime, ilan no ile ara" class="flex-1 p-3 text-sm outline-none">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <button type="submit" class="bg-[#3B5999] text-white px-12 font-bold hover:bg-[#2d4373]">ARA</button>
        </form>
    </div>

    {{-- ANA İÇERİK --}}
    <div class="w-[980px] mx-auto mt-4 mb-10 flex items-start">
        
        {{-- AKILLI SOL MENÜ --}}
        <div class="sidebar-box bg-white border border-[#d8dfea]">
            
            @if(request('model'))
                <div class="bg-[#f7f9fc] border-b border-[#d8dfea] p-3 flex flex-col gap-2">
                    <a href="/?category={{ request('category') }}&brand={{ request('brand') }}" class="text-[#3b5998] text-xs font-bold hover:underline flex items-center gap-1">
                        <span>◀</span> {{ request('brand') }} Modellerine Dön
                    </a>
                    <a href="/" class="text-gray-500 text-[11px] font-bold hover:text-[#1d2a5b] hover:underline flex items-center gap-1">
                        <span>⏪</span> Tüm Kategorilere Dön
                    </a>
                </div>
                <div class="p-3 border-b border-[#d8dfea] bg-white">
                    <h3 class="font-bold text-[#1d2a5b] text-[13px] mb-2">{{ request('brand') }} {{ request('model') }}</h3>
                </div>

            @elseif(request('brand'))
                <div class="bg-[#f7f9fc] border-b border-[#d8dfea] p-3 flex flex-col gap-2">
                    <a href="/?category={{ request('category') }}" class="text-[#3b5998] text-xs font-bold hover:underline flex items-center gap-1">
                        <span>◀</span> Markalara Dön
                    </a>
                    <a href="/" class="text-gray-500 text-[11px] font-bold hover:text-[#1d2a5b] hover:underline flex items-center gap-1">
                        <span>⏪</span> Tüm Kategorilere Dön
                    </a>
                </div>
                <div class="p-3 border-b border-[#d8dfea] bg-white">
                    <h3 class="font-bold text-[#1d2a5b] text-[13px] mb-2">{{ request('brand') }} Modelleri</h3>
                    <div class="flex flex-col gap-1.5 mt-2 max-h-96 overflow-y-auto pr-2 custom-scroll">
                        @if(isset($sidebarModels) && $sidebarModels->count() > 0)
                            @foreach($sidebarModels as $model)
                                <a href="/?category={{ request('category') }}&brand={{ request('brand') }}&model={{ $model->name }}" class="text-gray-600 text-[12px] hover:text-[#3b5998] hover:underline flex items-center gap-1.5 transition">
                                    <span class="text-[10px] text-gray-300">↳</span> {{ $model->name }}
                                </a>
                            @endforeach
                        @else
                            <span class="text-xs text-gray-400">Bu kategoride model bulunamadı.</span>
                        @endif
                    </div>
                </div>

            @elseif(request('category') && isset($secilenKategori))
                <div class="bg-[#f7f9fc] border-b border-[#d8dfea] p-3 flex flex-col gap-2">
                    @if($secilenKategori->parent)
                        <a href="/?category={{ $secilenKategori->parent->slug ?? $secilenKategori->parent->id }}" class="text-[#3b5998] text-xs font-bold hover:underline flex items-center gap-1">
                            <span>◀</span> {{ $secilenKategori->parent->name }}
                        </a>
                    @endif
                    <a href="/" class="text-gray-500 text-[11px] font-bold hover:text-[#1d2a5b] hover:underline flex items-center gap-1">
                        <span>⏪</span> Tüm Kategorilere Dön
                    </a>
                </div>

                @if($secilenKategori->subcategories && $secilenKategori->subcategories->count() > 0)
                    <div class="p-3 border-b border-[#d8dfea] bg-white">
                        <h3 class="font-bold text-[#1d2a5b] text-[13px] mb-2">{{ $secilenKategori->name }} Alt Kategorileri</h3>
                        <div class="flex flex-col gap-1.5 mt-2 max-h-96 overflow-y-auto pr-2 custom-scroll">
                            @foreach($secilenKategori->subcategories as $sub)
                                <a href="/?category={{ $sub->slug ?? $sub->id }}" class="text-gray-600 text-[12px] hover:text-[#3b5998] hover:underline flex items-center gap-1.5 transition">
                                    <span class="text-[10px] text-gray-300">↳</span> {{ $sub->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(isset($sidebarBrands) && $sidebarBrands->count() > 0)
                    <div class="p-3 border-b border-[#d8dfea] bg-white">
                        <h3 class="font-bold text-[#1d2a5b] text-[13px] mb-2">Markalar</h3>
                        <div class="flex flex-col gap-1.5 mt-2 max-h-96 overflow-y-auto pr-2 custom-scroll">
                            @foreach($sidebarBrands as $brand)
                                <a href="/?category={{ request('category') }}&brand={{ $brand->name }}" class="text-gray-600 text-[12px] hover:text-[#3b5998] hover:underline flex items-center gap-1.5 transition">
                                    <span class="text-[10px] text-gray-300">↳</span> {{ $brand->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            @else
                <div class="p-3 border-b border-[#d8dfea] bg-[#f7f9fc]">
                    <h3 class="font-bold text-[#1d2a5b] text-sm">Kategoriler</h3>
                </div>

                @if(isset($categories) && $categories->count() > 0)
                    @foreach($categories as $category)
                        <div class="main-cat-row">
                            <a href="/?category={{ $category->slug ?? $category->id }}" class="main-cat-link">
                                {{ $category->icon ?? '📁' }} {{ $category->name }}
                            </a>
                            @if($category->subcategories && $category->subcategories->count() > 0)
                                <div class="arrow-btn" onclick="toggleMenu('cat-{{ $category->id }}', this)">
                                    <span class="arrow">▶</span>
                                </div>
                            @endif
                        </div>
                        @if($category->subcategories && $category->subcategories->count() > 0)
                            <div id="cat-{{ $category->id }}" class="sub-cat-container hidden">
                                @foreach($category->subcategories as $sub)
                                    <a href="/?category={{ $sub->slug ?? $sub->id }}" class="sub-cat">
                                        {{ $sub->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="p-4 text-xs text-gray-500 text-center">Henüz kategori eklenmemiş.</div>
                @endif
            @endif

            @if(request('category'))
                <form action="/" method="GET" class="bg-[#f7f9fc]" onsubmit="return cleanEmptyInputs(this)">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                    @if(request('model')) <input type="hidden" name="model" value="{{ request('model') }}"> @endif
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif

                    <div class="p-3">
                        <h3 class="font-bold text-[#1d2a5b] text-sm mb-4 border-b border-gray-200 pb-2 flex justify-between items-center">
                            Filtreler
                            <a href="/?category={{ request('category') }}" class="text-red-500 text-[10px] hover:underline font-normal">Temizle</a>
                        </h3>

                        <div class="mb-5">
                            <label class="block text-xs font-bold text-gray-700 mb-2">Fiyat (TL)</label>
                            <div class="flex gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998]">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998]">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-bold text-gray-700 mb-2">Konum</label>
                            <input type="hidden" name="location" id="realLocation" value="{{ request('location') }}">
                            <select id="ilSelect" class="w-full border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998] mb-2 bg-white">
                                <option value="">İl Yükleniyor...</option>
                            </select>
                            <select id="ilceSelect" class="w-full border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998] bg-white" disabled>
                                <option value="">Önce İl Seçin</option>
                            </select>
                        </div>

                        @if(isset($categoryFeatures) && $categoryFeatures->count() > 0)
                            <div class="border-t border-gray-200 pt-3 mt-3">
                                @foreach($categoryFeatures as $feature)
                                    @if($feature->is_filterable)
                                        <div class="mb-4">
                                            <label class="block text-xs font-bold text-gray-700 mb-1.5">{{ $feature->name }}</label>
                                            
                                            @if($feature->type === 'number')
                                                <div class="flex gap-2">
                                                    <input type="number" name="features[{{ $feature->id }}][min]" value="{{ request("features.{$feature->id}.min") }}" placeholder="Min" class="w-1/2 border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998]">
                                                    <input type="number" name="features[{{ $feature->id }}][max]" value="{{ request("features.{$feature->id}.max") }}" placeholder="Max" class="w-1/2 border border-gray-300 p-2 text-xs outline-none focus:border-[#3b5998]">
                                                </div>
                                            
                                            @elseif($feature->type === 'select' && $feature->options)
                                                <div class="max-h-32 overflow-y-auto custom-scroll pr-1 border border-gray-100 p-1 bg-white">
                                                    @foreach(json_decode($feature->options) as $option)
                                                        @php
                                                            $isChecked = in_array($option, request("features.{$feature->id}", []));
                                                        @endphp
                                                        <label class="flex items-center gap-2 mb-1 cursor-pointer">
                                                            <input type="checkbox" name="features[{{ $feature->id }}][]" value="{{ $option }}" class="w-3 h-3 text-[#3b5998] rounded border-gray-300 focus:ring-[#3b5998]" {{ $isChecked ? 'checked' : '' }}>
                                                            <span class="text-xs text-gray-600">{{ $option }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                    </div>
                    
                    <button type="submit" class="w-full bg-[#3b5998] text-white font-bold py-3 text-sm hover:bg-[#2d4373] transition">
                        Filtrele
                    </button>
                </form>
            @endif
        </div>

        {{-- SAĞ TARAF: VİTRİN VE HARİTA SÜTUNU --}}
        <div class="flex-1 flex flex-col gap-4">
            
            {{-- 👑 EFSANEVİ VIP VİTRİN BÖLÜMÜ (MEYDANIN YILDIZLARI) --}}
            @php
                $vipListings = isset($listings) ? $listings->where('is_showcase', 1)->take(4) : collect();
            @endphp

            @if($vipListings->count() > 0)
            <div class="bg-gradient-to-b from-[#fffbeb] to-white border border-[#fde047] shadow-sm relative overflow-hidden rounded-sm p-4">
                <div class="absolute top-0 left-0 w-1/2 h-full bg-gradient-to-r from-transparent via-white/70 to-transparent vip-shine-effect z-10 pointer-events-none"></div>
                
                <div class="flex items-center justify-between mb-3 border-b border-yellow-200 pb-2">
                    <h2 class="text-yellow-800 font-black text-[15px] flex items-center gap-2">
                        👑 Meydanın Yıldızları
                    </h2>
                    <span class="text-[10px] bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-bold border border-yellow-200">Ayrıcalıklı İlanlar</span>
                </div>
                
                <div class="grid grid-cols-4 gap-3">
                    @foreach($vipListings as $vip)
                        <div class="bg-white border-2 border-yellow-400 p-1 hover:shadow-lg transition-all relative group cursor-pointer rounded-sm hover:-translate-y-1">
                            <a href="{{ route('listings.show', $vip->slug ?? $vip->id) }}" class="no-underline group block relative z-20">
                                <div class="relative overflow-hidden rounded-sm">
                                    @if(isset($vip->image) && $vip->image)
                                        <img src="{{ Str::startsWith($vip->image, 'http') ? $vip->image : asset('storage/' . $vip->image) }}" class="w-full h-[120px] object-cover transition-transform duration-500 group-hover:scale-110">
                                    @else
                                        <img src="https://via.placeholder.com/300x200?text=Resim+Yok" class="w-full h-[120px] object-cover transition-transform duration-500 group-hover:scale-110">
                                    @endif
                                    <div class="absolute bottom-0 w-full bg-gradient-to-t from-black/80 to-transparent p-2 pt-6 text-white text-[10px] font-bold flex items-center gap-1">
                                        📍 <span class="truncate">{{ $vip->location ?? 'Konum Yok' }}</span>
                                    </div>
                                </div>
                                <div class="mt-2 px-1 text-[#3b5998] font-bold text-[11px] leading-tight h-[30px] overflow-hidden group-hover:underline">
                                    {{ $vip->title }}
                                </div>
                                <div class="text-[#d00] font-black text-[13px] mt-1 text-center bg-gray-50 py-1 rounded-sm border border-gray-100">
                                    {{ number_format($vip->price, 0, ',', '.') }} TL
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- STANDART ARAMA SONUÇLARI --}}
            <div class="bg-white min-h-[500px] border border-[#d8dfea] p-4 relative">
                
                {{-- 🚀 HARİTA VE LİSTE GÖRÜNÜMÜ GEÇİŞ BUTONLARI --}}
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h2 class="text-[#1d2a5b] font-bold text-[15px]">
                        Arama Sonuçları 
                        <span class="text-gray-400 font-normal text-xs ml-1">({{ isset($listings) ? $listings->total() : 0 }} ilan)</span>
                    </h2>
                    
                    <div class="flex items-center bg-gray-100 p-1 rounded-md border border-gray-200">
                        <button type="button" id="btnListView" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded shadow-sm transition-all bg-white text-[#1d2a5b]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg> Liste
                        </button>
                        <button type="button" id="btnMapView" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded transition-all text-gray-500 hover:text-[#1d2a5b]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg> Haritada Gör
                        </button>
                    </div>
                </div>

                {{-- 1. STANDART LİSTE GÖRÜNÜMÜ KUTUSU --}}
                <div id="listViewContainer" class="block">
                    <div class="showcase-grid">
                        @if(isset($listings) && $listings->count() > 0)
                            @foreach($listings as $listing)
                                <div class="ad-card relative {{ $listing->is_showcase ? '!border-yellow-400 bg-yellow-50/20' : '' }}">
                                    @if($listing->is_showcase)
                                        <div class="absolute top-1 left-1 bg-yellow-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow-sm z-10 flex items-center gap-1">
                                            ⭐ Meydanın Yıldızı
                                        </div>
                                    @endif

                                    <a href="{{ route('listings.show', $listing->slug ?? $listing->id) }}" class="no-underline group block">
                                        <div class="relative">
                                            @if(isset($listing->image) && $listing->image)
                                                <img src="{{ Str::startsWith($listing->image, 'http') ? $listing->image : asset('storage/' . $listing->image) }}" class="ad-image">
                                            @else
                                                <img src="https://via.placeholder.com/300x200?text=Resim+Yok" class="ad-image">
                                            @endif
                                        </div>
                                        
                                        <div class="ad-title">{{ $listing->title }}</div>
                                        <div class="text-[#888] text-[10px] mb-1">{{ $listing->location }}</div>
                                        <div class="ad-price">{{ number_format($listing->price, 0, ',', '.') }} TL</div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <div style="grid-column: 1 / -1;" class="flex flex-col items-center justify-center bg-gray-50 py-16 px-4 rounded-lg border border-gray-200 border-dashed text-center">
                                <div class="bg-white text-[#1d2a5b] p-6 rounded-full mb-5 shadow-sm border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                </div>
                                <h3 class="text-xl font-black text-[#1d2a5b] mb-2">Burası Biraz Sessiz...</h3>
                                <p class="text-gray-500 mb-6 text-sm max-w-sm">Şu an bu alanda aradığın kriterlere uygun ilan bulunamadı. İlk ilanı sen vermek ister misin?</p>
                                <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 bg-[#3b5998] hover:bg-[#2d4373] text-white font-bold py-2.5 px-6 rounded transition duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg> Hemen İlan Ver
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    {{-- 🚀 SAYFALAMA LİNKLERİ (BURAYA EKLENDİ) --}}
                    @if(isset($listings) && $listings->hasPages())
                        <div class="mt-8 mb-2 flex justify-center">
                            {{ $listings->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>

                {{-- 🚀 2. DEV HARİTA GÖRÜNÜMÜ KUTUSU (Başlangıçta Gizli) --}}
                <div id="mapViewContainer" class="hidden">
                    <div class="relative w-full h-[700px] border border-gray-300 rounded overflow-hidden">
                        {{-- Harita Motoru --}}
                        <div id="main-leaflet-map" class="w-full h-full bg-gray-100 z-10"></div>
                        
                        {{-- Yükleniyor Uyarısı --}}
                        <div id="mapLoader" class="absolute inset-0 bg-white/80 z-20 flex flex-col items-center justify-center hidden backdrop-blur-sm">
                            <div class="w-10 h-10 border-4 border-[#1d2a5b] border-t-transparent rounded-full animate-spin mb-3"></div>
                            <div class="font-bold text-[#1d2a5b] text-sm">İlanlar Haritaya Yerleştiriliyor...</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- 3. YAKIN ZAMANDA İNCELEDİKLERİNİZ BÖLÜMÜ --}}
            @php
                $recentIds = session()->get('recently_viewed', []);
                $recentListings = collect();

                if(count($recentIds) > 0) {
                    $idString = implode(',', $recentIds);
                    $recentListings = \App\Models\Listing::whereIn('id', $recentIds)
                        ->orderByRaw("FIELD(id, $idString)")
                        ->get();
                }
            @endphp

            @if($recentListings->count() > 0)
                <div class="bg-white border border-[#d8dfea] p-4">
                    <h2 class="text-[#1d2a5b] font-bold text-sm mb-3 border-b pb-2">
                        Yakın Zamanda İnceledikleriniz
                    </h2>
                    
                    <div class="showcase-grid">
                        @foreach($recentListings as $listing)
                            <div class="ad-card relative {{ $listing->is_showcase ? '!border-yellow-400 bg-yellow-50/20' : '' }}">
                                @if($listing->is_showcase)
                                    <div class="absolute top-1 left-1 bg-yellow-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow-sm z-10 flex items-center gap-1">
                                        ⭐ Meydanın Yıldızı
                                    </div>
                                @endif
                                
                                <a href="{{ route('listings.show', $listing->slug ?? $listing->id) }}" class="no-underline group block">
                                    <div class="relative">
                                        @if(isset($listing->image) && $listing->image)
                                            <img src="{{ Str::startsWith($listing->image, 'http') ? $listing->image : asset('storage/' . $listing->image) }}" class="ad-image">
                                        @else
                                            <img src="https://via.placeholder.com/300x200?text=Resim+Yok" class="ad-image">
                                        @endif
                                    </div>
                                    <div class="ad-title">{{ $listing->title }}</div>
                                    <div class="text-[#888] text-[10px] mb-1">{{ $listing->location ?? 'Konum Yok' }}</div>
                                    <div class="ad-price">{{ number_format($listing->price, 0, ',', '.') }} TL</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>

    {{-- PHP'den JavaScript'e Harita Verilerini Aktarma --}}
    @php
        $mapData = [];
        if(isset($listings) && $listings->count() > 0) {
            foreach($listings as $l) {
                if($l->location) {
                    $mapData[] = [
                        'id' => $l->id,
                        'title' => $l->title,
                        'price' => number_format($l->price, 0, ',', '.') . ' TL',
                        'location' => $l->location,
                        'image' => $l->image ? (Str::startsWith($l->image, 'http') ? $l->image : asset('storage/' . $l->image)) : 'https://via.placeholder.com/300x200?text=Resim+Yok',
                        'url' => route('listings.show', $l->slug ?? $l->id)
                    ];
                }
            }
        }
    @endphp

    {{-- 🚀 LEAFLET.JS HARİTA MOTORU --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // FORM TEMİZLEME VE OPTİMİZASYON
        function cleanEmptyInputs(form) {
            let elements = form.querySelectorAll('input, select');
            elements.forEach(function(el) {
                // Checkboxların value değeri vardır ama seçili değillerse gönderilmesini engelliyoruz
                if (el.type === 'checkbox') {
                    if (!el.checked) {
                        el.disabled = true;
                    }
                } else if (!el.value) {
                    el.disabled = true;
                }
            });
            return true;
        }

        // GERİ TUŞU SORUNUNU ÇÖZEN JAVASCRIPT
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });

        // SOL MENÜ AÇILIR/KAPANIR EFEKT
        function toggleMenu(menuId, row) {
            var menu = document.getElementById(menuId);
            var arrow = row.querySelector('.arrow');
            
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                if(arrow) arrow.innerHTML = "▼";
            } else {
                menu.classList.add('hidden');
                if(arrow) arrow.innerHTML = "▶";
            }
        }

        // İL-İLÇE SEÇİMİ VE KONUM GÜNCELLEME
        document.addEventListener("DOMContentLoaded", function() {
            const ilSelect = document.getElementById('ilSelect');
            const ilceSelect = document.getElementById('ilceSelect');
            const realLocation = document.getElementById('realLocation');

            if (!ilSelect) return;

            let currentIl = "";
            let currentIlce = "";
            if(realLocation && realLocation.value) {
                let parts = realLocation.value.split(', ');
                currentIl = parts[0] || "";
                currentIlce = parts[1] || "";
            }

            fetch('https://turkiyeapi.dev/api/v1/provinces')
                .then(res => res.json())
                .then(result => {
                    const data = result.data;
                    ilSelect.innerHTML = '<option value="">Tüm İller</option>';
                    
                    data.forEach(sehir => {
                        let option = document.createElement('option');
                        option.value = sehir.name;
                        option.textContent = sehir.name;
                        if(sehir.name === currentIl) option.selected = true;
                        ilSelect.appendChild(option);
                    });

                    if(currentIl) fillIlceler(data, currentIl, currentIlce);

                    ilSelect.addEventListener('change', function() {
                        currentIl = this.value;
                        currentIlce = "";
                        fillIlceler(data, currentIl, "");
                        updateLocation();
                    });

                    if (ilceSelect) {
                        ilceSelect.addEventListener('change', function() {
                            currentIlce = this.value;
                            updateLocation();
                        });
                    }
                })
                .catch(err => {
                    console.error("API Hatası:", err);
                    ilSelect.innerHTML = '<option value="">Hata Oluştu</option>';
                });

            function fillIlceler(data, secilenIl, secilenIlce) {
                if(!ilceSelect) return;
                ilceSelect.innerHTML = '<option value="">Tüm İlçeler</option>';
                if(!secilenIl) {
                    ilceSelect.disabled = true;
                    return;
                }

                ilceSelect.disabled = false;
                let sehirData = data.find(s => s.name === secilenIl);

                if(sehirData && sehirData.districts) {
                    sehirData.districts.forEach(ilce => {
                        let option = document.createElement('option');
                        option.value = ilce.name;
                        option.textContent = ilce.name;
                        if(ilce.name === secilenIlce) option.selected = true;
                        ilceSelect.appendChild(option);
                    });
                }
            }

            function updateLocation() {
                if (!realLocation) return;
                if(currentIl && currentIlce) {
                    realLocation.value = currentIl + ', ' + currentIlce;
                } else if(currentIl) {
                    realLocation.value = currentIl;
                } else {
                    realLocation.value = "";
                }
            }
        });

        // 🚀 DEV HARİTA SİSTEMİ MİMARİSİ
        document.addEventListener("DOMContentLoaded", function() {
            const btnListView = document.getElementById('btnListView');
            const btnMapView = document.getElementById('btnMapView');
            const listViewContainer = document.getElementById('listViewContainer');
            const mapViewContainer = document.getElementById('mapViewContainer');
            const mapLoader = document.getElementById('mapLoader');
            
            let map;
            let mapInitialized = false;
            
            // VS CODE Hata Vermesin Diye Güvenli Veri Çekimi
            const mapDataString = '{!! json_encode($mapData ?? [], JSON_HEX_APOS | JSON_HEX_QUOT) !!}';
            const listingsData = JSON.parse(mapDataString);
            
            // API'yi yormamak için aynı adreslerin koordinatlarını hafızada tutacağız
            const geocodeCache = {}; 

            // Özel SVG Kırmızı Pin
            const customRedPin = L.divIcon({
                html: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#dc2626" width="40px" height="40px" style="filter: drop-shadow(2px 4px 4px rgba(0,0,0,0.4)); margin-top:-20px; margin-left:-10px;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>`,
                className: "custom-svg-pin",
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            });

            // Adresi Koordinata Çeviren Asenkron Zeki Motor
            async function getCoordinates(locationStr) {
                if (!locationStr) return null;
                
                if (geocodeCache[locationStr]) return geocodeCache[locationStr];

                let parts = locationStr.split(',');
                let cleanQuery = locationStr.replace('Mah.', 'Mahallesi');
                let coords = null;

                try {
                    let res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cleanQuery)}`);
                    let data = await res.json();

                    if (data.length === 0 && parts.length >= 2) {
                        let cityDistrict = parts[0].trim() + ', ' + parts[1].trim();
                        res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cityDistrict)}`);
                        data = await res.json();
                    }

                    if (data.length === 0 && parts.length >= 1) {
                        let cityOnly = parts[0].trim();
                        res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cityOnly)}`);
                        data = await res.json();
                    }

                    if (data && data.length > 0) {
                        coords = { lat: parseFloat(data[0].lat), lon: parseFloat(data[0].lon) };
                        geocodeCache[locationStr] = coords; 
                    }
                } catch (e) { console.log("Harita Bulunamadı:", e); }

                await new Promise(r => setTimeout(r, 600)); 
                return coords;
            }

            // Haritayı Başlatan Ana Fonksiyon
            async function initMap() {
                if (mapInitialized || listingsData.length === 0) return;
                mapInitialized = true;
                
                mapLoader.classList.remove('hidden'); 

                map = L.map('main-leaflet-map').setView([39.0, 35.0], 6);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                let markersGroup = L.featureGroup(); 

                for (let i = 0; i < listingsData.length; i++) {
                    const item = listingsData[i];
                    const coords = await getCoordinates(item.location);
                    
                    if (coords) {
                        const offsetLat = coords.lat + (Math.random() - 0.5) * 0.015;
                        const offsetLon = coords.lon + (Math.random() - 0.5) * 0.015;

                        const popupContent = `
                            <a href="${item.url}" style="text-decoration:none; color:inherit; display:block; width:160px;">
                                <img src="${item.image}" style="width:100%; height:110px; object-fit:cover; border-radius:6px; margin-bottom:8px;">
                                <div style="font-weight:900; color:#1d2a5b; font-size:12px; line-height:1.2; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; line-clamp:2; -webkit-box-orient:vertical;">${item.title}</div>
                                <div style="color:#d00; font-weight:900; font-size:14px; margin-top:4px;">${item.price}</div>
                                <div style="color:#888; font-size:10px; margin-top:2px;">📍 ${item.location}</div>
                            </a>
                        `;

                        let marker = L.marker([offsetLat, offsetLon], {icon: customRedPin})
                                      .bindPopup(popupContent);
                        
                        markersGroup.addLayer(marker);
                        marker.addTo(map);
                    }
                }

                if (markersGroup.getLayers().length > 0) {
                    map.fitBounds(markersGroup.getBounds(), { padding: [50, 50] });
                }

                mapLoader.classList.add('hidden'); 
            }

            // GÖRÜNÜM GEÇİŞ BUTONLARI DİNLEYİCİSİ
            if(btnListView && btnMapView) {
                btnListView.addEventListener('click', function() {
                    btnListView.classList.replace('bg-white', 'bg-[#1d2a5b]');
                    btnListView.classList.replace('text-[#1d2a5b]', 'text-white');
                    btnListView.classList.add('shadow-sm');
                    
                    btnMapView.classList.replace('bg-[#1d2a5b]', 'bg-white');
                    btnMapView.classList.replace('text-white', 'text-gray-500');
                    btnMapView.classList.remove('shadow-sm');

                    mapViewContainer.classList.add('hidden');
                    listViewContainer.classList.remove('hidden');
                });

                btnMapView.addEventListener('click', function() {
                    btnMapView.classList.replace('bg-white', 'bg-[#1d2a5b]');
                    btnMapView.classList.replace('text-gray-500', 'text-white');
                    btnMapView.classList.add('shadow-sm');
                    
                    btnListView.classList.replace('bg-[#1d2a5b]', 'bg-white');
                    btnListView.classList.replace('text-white', 'text-[#1d2a5b]');
                    btnListView.classList.remove('shadow-sm');

                    listViewContainer.classList.add('hidden');
                    mapViewContainer.classList.remove('hidden');

                    initMap();
                    
                    if (map) {
                        setTimeout(() => { map.invalidateSize(); }, 300);
                    }
                });
            }
        });
    </script>
    <button id="chatbotToggle" class="fixed bottom-6 right-6 w-16 h-16 rounded-full shadow-2xl flex items-center justify-center text-white transition-all duration-300 z-50 group pulse-ring border-2 border-white/20" style="background: linear-gradient(135deg, #3B5999 0%, #2d4373 100%);">
    <span class="absolute inset-0 rounded-full bg-white opacity-0 group-hover:opacity-20 transition-opacity duration-300"></span>
    
    <svg id="chatbotIcon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 group-hover:rotate-[-10deg] transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
    </svg>

    <span class="absolute top-0 right-0 flex h-4 w-4">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border border-white text-[9px] items-center justify-center font-bold">1</span>
    </span>
</button>

<style>
    @keyframes pulse-ring { 0% { transform: scale(0.9); opacity: 0.8; } 80%, 100% { transform: scale(1.3); opacity: 0; } }
    .pulse-ring::before { content: ''; position: absolute; left: -5px; top: -5px; width: calc(100% + 10px); height: calc(100% + 10px); background-color: #3B5999; border-radius: 9999px; box-shadow: 0 0 10px rgba(59, 89, 153, 0.5); animation: pulse-ring 1.5s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite; z-index: -1; }
    #chatMessages::-webkit-scrollbar { width: 6px; }
    #chatMessages::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    #chatMessages::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
</style>

<div id="chatbotWindow" class="fixed bottom-28 right-6 w-80 md:w-[400px] bg-white rounded-3xl shadow-2xl border border-gray-100 hidden flex flex-col z-50 overflow-hidden transform scale-95 opacity-0 transition-all duration-300 ease-out" style="height: 550px; border-bottom-right-radius: 5px;">
    
    <div id="chatResetOverlay" class="absolute inset-0 bg-white/80 backdrop-blur-sm z-50 hidden flex-col items-center justify-center p-6">
        <div class="bg-white border border-gray-200 shadow-2xl rounded-2xl p-5 w-full max-w-[280px] transform scale-95 transition-transform duration-300 flex flex-col items-center text-center">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-800 text-sm mb-1">Sohbeti Temizle</h4>
            <p class="text-xs text-gray-500 mb-5 leading-relaxed">Sohbet geçmişini silip ilk baştaki menüye dönmek istediğinize emin misiniz?</p>
            <div class="flex gap-2 w-full">
                <button id="btnCancelReset" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold py-2.5 rounded-xl transition-colors">İptal</button>
                <button id="btnConfirmReset" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-2.5 rounded-xl shadow-md transition-colors">Temizle</button>
            </div>
        </div>
    </div>

    <div class="px-5 py-4 text-white flex justify-between items-center shadow-md relative z-20 shrink-0" style="background: linear-gradient(135deg, #3B5999 0%, #2d4373 100%);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center font-black text-xl border border-white/20 shrink-0">SM</div>
            <div class="flex flex-col">
                <h3 class="font-bold text-sm tracking-tight leading-tight">Akıllı Destek Asistanı</h3>
                <span class="text-[10px] text-green-100 flex items-center gap-1.5 font-medium mt-0.5"><span class="w-2 h-2 rounded-full bg-green-400 animate-pulse border border-white"></span> Çevrimiçi</span>
            </div>
        </div>
        
        <div class="flex items-center gap-4 ml-2 shrink-0">
            <button id="chatbotReset" class="text-white hover:text-red-200 transition-transform hover:scale-110 flex items-center justify-center" title="Sohbeti Temizle">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </button>
            <button id="chatbotClose" class="text-white hover:text-gray-200 transition-transform hover:scale-110 flex items-center justify-center" title="Kapat">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div id="chatMessages" class="flex-1 p-5 overflow-y-auto bg-gray-50 flex flex-col gap-4 text-sm relative z-10"></div>

    <div id="chatTyping" class="px-5 pb-2 hidden bg-gray-50 shrink-0 z-10">
        <div class="bg-white border border-gray-100 shadow-sm text-gray-500 text-[11px] px-3 py-2 rounded-2xl rounded-bl-sm inline-flex items-center gap-1.5">
            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></span>
            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
        </div>
    </div>

    <div class="p-3 bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-10 shrink-0">
        <form id="chatForm" class="flex items-center gap-2">
            <input type="text" id="chatInput" placeholder="Sorunuzu buraya yazın..." class="flex-1 bg-gray-100 border border-gray-200 focus:border-[#3B5999] focus:bg-white text-sm rounded-full py-2.5 px-4 outline-none transition-all" autocomplete="off">
            <button type="submit" id="chatSendBtn" class="w-11 h-11 bg-[#3B5999] hover:bg-[#2d4373] text-white rounded-full flex items-center justify-center shadow-md transition-transform hover:scale-105 disabled:opacity-50 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById('chatbotToggle');
        const closeBtn = document.getElementById('chatbotClose');
        const resetBtn = document.getElementById('chatbotReset');
        const windowDiv = document.getElementById('chatbotWindow');
        const messagesDiv = document.getElementById('chatMessages');
        const typingIndicator = document.getElementById('chatTyping');
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');
        const sendBtn = document.getElementById('chatSendBtn');
        const toggleIcon = document.getElementById('chatbotIcon');
        
        // Onay kutusu elemanları
        const overlay = document.getElementById('chatResetOverlay');
        const btnCancelReset = document.getElementById('btnCancelReset');
        const btnConfirmReset = document.getElementById('btnConfirmReset');

        function getTime() {
            const now = new Date();
            return String(now.getHours()).padStart(2, '0') + ":" + String(now.getMinutes()).padStart(2, '0');
        }

        // --- AÇILIŞ/KAPANIŞ ---
        function toggleChat() {
            if (windowDiv.classList.contains('hidden')) {
                windowDiv.classList.remove('hidden');
                setTimeout(() => {
                    windowDiv.classList.remove('scale-95', 'opacity-0');
                    windowDiv.classList.add('scale-100', 'opacity-100');
                    toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />'; // Çarpı İkonu
                }, 10); 
            } else {
                windowDiv.classList.add('scale-95', 'opacity-0');
                windowDiv.classList.remove('scale-100', 'opacity-100');
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />'; // Kulaklık İkonu
                setTimeout(() => { windowDiv.classList.add('hidden'); }, 300);
            }
        }
        toggleBtn.addEventListener('click', toggleChat);
        closeBtn.addEventListener('click', toggleChat);

        // --- YENİ ONAY KUTUSU MANTIĞI ---
        resetBtn.addEventListener('click', function() {
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            setTimeout(() => {
                overlay.querySelector('div').classList.remove('scale-95');
                overlay.querySelector('div').classList.add('scale-100');
            }, 10);
        });

        // İptale basınca gizle
        btnCancelReset.addEventListener('click', function() {
            overlay.querySelector('div').classList.remove('scale-100');
            overlay.querySelector('div').classList.add('scale-95');
            setTimeout(() => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }, 200);
        });

        // Temizleye basınca işlemi yap ve gizle
        btnConfirmReset.addEventListener('click', function() {
            sessionStorage.removeItem('sm_chat_history');
            sessionStorage.removeItem('sm_chat_interaction');
            sessionStorage.removeItem('sm_live_support');
            loadHistory();
            
            // Gizle
            overlay.querySelector('div').classList.remove('scale-100');
            overlay.querySelector('div').classList.add('scale-95');
            setTimeout(() => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }, 200);
        });

        const defaultMessageHtml = `
            <div class="bg-white p-4 rounded-2xl rounded-bl-sm shadow-sm border border-gray-100 self-start max-w-[90%] text-gray-700 leading-relaxed relative pb-6">
                Merhaba! Ben Satış Meydanı Akıllı Asistanı 👋 <br><br> Size en hızlı şekilde yardımcı olabilmem için sorunuzu yazabilir veya aşağıdaki konulardan birini seçebilirsiniz:
                
                <div class="mt-4 flex flex-col gap-2 quick-replies-container">
                    <button class="quick-reply-btn bg-blue-50 text-[#3B5999] hover:bg-[#3B5999] hover:text-white border border-blue-100 text-left text-xs font-bold p-2.5 rounded-lg transition-colors" data-topic="İlan Verme ve Düzenleme İşlemleri">📝 İlan Verme ve Düzenleme</button>
                    <button class="quick-reply-btn bg-blue-50 text-[#3B5999] hover:bg-[#3B5999] hover:text-white border border-blue-100 text-left text-xs font-bold p-2.5 rounded-lg transition-colors" data-topic="Üyelik ve Hesap İşlemleri">🔐 Üyelik ve Hesap İşlemleri</button>
                    <button class="quick-reply-btn bg-blue-50 text-[#3B5999] hover:bg-[#3B5999] hover:text-white border border-blue-100 text-left text-xs font-bold p-2.5 rounded-lg transition-colors" data-topic="Güvenli Alışveriş ve Şikayet">🛡️ Güvenli Alışveriş ve Şikayet</button>
                    <button class="quick-reply-btn bg-blue-50 text-[#3B5999] hover:bg-[#3B5999] hover:text-white border border-blue-100 text-left text-xs font-bold p-2.5 rounded-lg transition-colors" data-topic="İlanımı Nasıl Daha Hızlı Satarım?">🚀 İlanımı Nasıl Hızlı Satarım?</button>
                </div>
                <span class="text-[9px] text-gray-400 absolute bottom-1 right-2">${getTime()}</span>
            </div>
        `;

        function loadHistory() {
            let savedMessages = sessionStorage.getItem('sm_chat_history');
            if (savedMessages) {
                messagesDiv.innerHTML = savedMessages;
            } else {
                messagesDiv.innerHTML = defaultMessageHtml;
            }
            attachEventListenersToDynamicButtons();
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        loadHistory();

        function appendMessage(text, isUser = false, showFeedback = false) {
            const div = document.createElement('div');
            const time = getTime();

            if(isUser) {
                div.className = "bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-3.5 rounded-2xl rounded-br-sm shadow-md self-end max-w-[85%] leading-relaxed relative pb-5";
                div.innerHTML = `${text} <span class="text-[9px] text-blue-200 absolute bottom-1 right-2">${time}</span>`;
            } else {
                div.className = "bg-white p-4 rounded-2xl rounded-bl-sm shadow-sm border border-gray-100 self-start max-w-[90%] text-gray-700 leading-relaxed relative pb-6";
                text = text.replace(/\*\*(.*?)\*\*/g, '<b class="font-bold text-gray-900">$1</b>'); 
                
                let feedbackHtml = '';
                if(showFeedback) {
                    feedbackHtml = `
                        <div class="mt-3 pt-2 border-t border-gray-100 flex items-center justify-between feedback-box">
                            <span class="text-[10px] font-bold text-gray-400">Cevap yardımcı oldu mu?</span>
                            <div class="flex gap-2 text-base">
                                <button class="feedback-btn like-btn hover:scale-125 transition-transform" title="Evet">👍</button>
                                <button class="feedback-btn dislike-btn hover:scale-125 transition-transform" title="Hayır">👎</button>
                            </div>
                        </div>
                    `;
                }
                div.innerHTML = `${text} ${feedbackHtml} <span class="text-[9px] text-gray-400 absolute bottom-1 right-2">${time}</span>`;
            }
            
            messagesDiv.appendChild(div);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;

            if(isUser) {
                const qrContainers = messagesDiv.querySelectorAll('.quick-replies-container');
                qrContainers.forEach(c => c.style.display = 'none'); 
            }

            sessionStorage.setItem('sm_chat_history', messagesDiv.innerHTML);
            attachEventListenersToDynamicButtons(); 
        }

        function sendMessageToAI(messageText) {
            appendMessage(messageText, true);
            chatInput.value = '';
            
            typingIndicator.classList.remove('hidden');
            messagesDiv.appendChild(typingIndicator); 
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
            
            sendBtn.disabled = true;
            chatInput.disabled = true;

            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

            fetch("{{ route('ai.chat') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ topic: messageText })
            })
            .then(response => response.json())
            .then(data => {
                typingIndicator.classList.add('hidden');
                if(data.success) { appendMessage(data.message, false, true); } 
                else { appendMessage("Özür dilerim, şu an sunuculara ulaşamıyorum.", false); }
            })
            .catch(error => { typingIndicator.classList.add('hidden'); appendMessage("Bir hata oluştu. Lütfen bağlantınızı kontrol edin.", false); })
            .finally(() => { sendBtn.disabled = false; chatInput.disabled = false; chatInput.focus(); });
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const text = chatInput.value.trim();
            if(text !== "") { sendMessageToAI(text); }
        });

        function attachEventListenersToDynamicButtons() {
            const quickBtns = messagesDiv.querySelectorAll('.quick-reply-btn');
            quickBtns.forEach(btn => {
                if(!btn.dataset.bound) {
                    btn.addEventListener('click', function() { sendMessageToAI(this.getAttribute('data-topic')); });
                    btn.dataset.bound = "true";
                }
            });

            const likeBtns = messagesDiv.querySelectorAll('.like-btn');
            const dislikeBtns = messagesDiv.querySelectorAll('.dislike-btn');

            likeBtns.forEach(btn => {
                if(!btn.dataset.bound) {
                    btn.addEventListener('click', function() {
                        this.closest('.feedback-box').innerHTML = '<span class="text-[10px] font-bold text-green-600">✅ Bizi değerlendirdiğiniz için teşekkürler!</span>';
                        sessionStorage.setItem('sm_chat_history', messagesDiv.innerHTML);
                    });
                    btn.dataset.bound = "true";
                }
            });

            dislikeBtns.forEach(btn => {
                if(!btn.dataset.bound) {
                    btn.addEventListener('click', function() {
                        this.closest('.feedback-box').innerHTML = `
                            <div class="flex flex-col gap-2 w-full mt-1">
                                <span class="text-[10px] font-bold text-red-500">⚠️ Sizi temsilcimize aktarıyorum.</span>
                                <button class="live-support-trigger bg-gradient-to-r from-red-500 to-orange-500 text-white text-[11px] font-black p-2 rounded-lg shadow-sm hover:scale-[1.02] transition-transform w-full text-center">👤 Canlı Desteğe Bağlan</button>
                            </div>
                        `;
                        sessionStorage.setItem('sm_chat_history', messagesDiv.innerHTML);
                        attachEventListenersToDynamicButtons(); 
                    });
                    btn.dataset.bound = "true";
                }
            });

            const liveTriggers = messagesDiv.querySelectorAll('.live-support-trigger');
            liveTriggers.forEach(btn => {
                if(!btn.dataset.bound) {
                    btn.addEventListener('click', function() {
                        appendMessage("Müşteri temsilcisine bağlanmak istiyorum.", true);
                        this.closest('.feedback-box').innerHTML = '<span class="text-[10px] font-bold text-green-600">✅ Talebiniz alındı!</span>';
                        sessionStorage.setItem('sm_chat_history', messagesDiv.innerHTML);
                        
                        typingIndicator.classList.remove('hidden');
                        messagesDiv.appendChild(typingIndicator);
                        messagesDiv.scrollTop = messagesDiv.scrollHeight;

                        setTimeout(() => {
                            typingIndicator.classList.add('hidden');
                            appendMessage("<b>Şu an temsilcilerimiz meşgul.</b> Talebiniz sisteme iletildi. Kayıtlı e-posta adresiniz üzerinden en kısa sürede iletişime geçeceğiz. 🙏", false);
                        }, 1500);
                    });
                    btn.dataset.bound = "true";
                }
            });
        }
    });
</script>
<footer class="w-full bg-[#fdfdfd] border-t border-[#ddd] mt-20 pt-10 pb-10">
    <div class="max-w-[980px] mx-auto px-4">
        <div class="grid grid-cols-4 gap-8 text-[12px]">
            
            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Kurumsal</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('hakkimizda') }}" class="hover:underline">Hakkımızda</a></li>
                    <li><a href="{{ route('iletisim') }}" class="hover:underline">İletişim</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Hizmetlerimiz</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('doping') }}" class="hover:underline">Doping</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Gizlilik ve Kullanım</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('guvenli-alisveris') }}" class="hover:underline">Güvenli Alışverişin İpuçları</a></li>
                    <li><a href="{{ route('kullanim-kosullari') }}" class="hover:underline">Kullanım Koşulları</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#1d2a5b] mb-4 uppercase">Destek Merkezi</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('feedback.create') }}" class="flex items-center gap-2 text-[#3b5998] font-bold hover:underline">
                            <span>💡</span> İstek, Öneri ve Şikayet Bildir
                        </a>
                    </li>
                    <li class="text-gray-400 mt-4 leading-relaxed">
                        Fikirleriniz bizim için değerlidir. Satış Meydanı'nı birlikte geliştirelim.
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-[#eee] text-center text-gray-400 text-[11px]">
            Copyright © 2024-2026 satismeydani.com
        </div>
    </div>
</footer>

</body>
</html>