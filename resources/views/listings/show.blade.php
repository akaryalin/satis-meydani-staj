<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    @php
        // KULLANICININ KLASÖRLERİNİ ÇEK
        $userFolders = collect();
        if(\Illuminate\Support\Facades\Auth::check()) {
            $userFolders = \App\Models\FavoriteFolder::where('user_id', \Illuminate\Support\Facades\Auth::id())->get();
        }

        // KATEGORİ VE MARKA BİLGİLERİNİ HAZIRLA
        $kategoriAd = 'Kategori Seçilmemiş';
        $kategoriSlug = '';
        $gercekKategori = $listing->category()->first();
        if (!$gercekKategori && $listing->category_id) {
            $gercekKategori = \Illuminate\Support\Facades\DB::table('categories')->where('id', $listing->category_id)->first();
        }
        if ($gercekKategori) {
            $kategoriAd = $gercekKategori->name;
            $kategoriSlug = $gercekKategori->slug ?? $gercekKategori->id;
        }

        $marka = null; $model = null;
        if($listing->details && is_array($listing->details)) {
            $lowerDetails = array_change_key_case($listing->details, CASE_LOWER);
            $marka = $lowerDetails['marka'] ?? null;
            $model = $lowerDetails['model'] ?? null;
        }

        // 🚀 SEO VE SOSYAL MEDYA (OG) İÇİN ÖZEL DEĞİŞKENLER
        $metaDescription = trim(preg_replace('/\s+/', ' ', strip_tags($listing->description)));
        $metaDescription = \Illuminate\Support\Str::limit($metaDescription, 150);
        
        $ogImage = $listing->image ? asset('storage/' . str_replace('public/', '', $listing->image)) : 'https://via.placeholder.com/600x400?text=Satis+Meydani';
    @endphp

    <title>{{ $listing->title }} - SATIŞ MEYDANI</title>
    
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $kategoriAd }}, {{ $marka }}, {{ $model }}, {{ $listing->location }}, satılık, ilan, ikinci el, sıfır, satış meydanı">
    
    <meta property="og:site_name" content="Satış Meydanı">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $listing->title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    
    {{-- 🚀 LEAFLET.JS HARİTA CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <style>
        body { background-color: #f3f4f6; font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; }
        
        /* Swiper Ayarları */
        .swiper-button-next, .swiper-button-prev { 
            color: #1d2a5b !important; transform: scale(0.6); 
            background: rgba(255,255,255,0.9); width: 40px; height: 40px; 
            border-radius: 50%; z-index: 50 !important; border: 1px solid #ddd;
        }
        .thumbSwiper .swiper-slide { opacity: 0.5; cursor: pointer; transition: 0.2s; border: 2px solid transparent; border-radius: 4px; }
        .thumbSwiper .swiper-slide-thumb-active { opacity: 1; border-color: #1d2a5b; }
        .thumbSwiper img { width: 100%; height: 100%; object-fit: cover; border-radius: 2px; }
        .fancybox__backdrop { background: rgba(0, 0, 0, 0.9) !important; }

        /* Bilgi Tablosu */
        .info-table tr { border-bottom: 1px dotted #ccc; }
        .info-table tr:last-child { border-bottom: none; }
        .info-table td { padding: 8px 0; font-size: 13px; }
        .info-table td:first-child { font-weight: bold; color: #555; width: 45%; }
        .info-table td:last-child { color: #111; font-weight: 600; }
        .info-table tr:hover { background-color: #f9f9f9; }

        /* Sekmeler */
        .shb-tab { padding: 12px 24px; font-weight: bold; font-size: 13px; cursor: pointer; border: 1px solid transparent; margin-bottom: -1px; border-radius: 6px 6px 0 0; transition: all 0.2s; }
        .shb-tab.active { background: white; color: #1d2a5b; border-color: #ccc #ccc white #ccc; border-top: 3px solid #1d2a5b; }
        .shb-tab.inactive { background: #f0f0f0; color: #666; border-color: #ccc; }
        .shb-tab.inactive:hover { background: #e9e9e9; }
        
        /* Harita Z-Index Düzeltmesi */
        .leaflet-container { z-index: 10; }
    </style>
</head>
<body class="pb-10 relative">

    @include('navbar')

    <div class="max-w-[1100px] mx-auto mt-4 bg-white border border-[#ccc] shadow-sm rounded-md overflow-hidden">
        
        {{-- BREADCRUMBS --}}
        <div class="px-6 py-3 border-b border-[#ccc] bg-[#f9f9f9] rounded-t-md">
            <nav class="text-[11px] text-gray-500 flex items-center gap-2 font-semibold">
                <a href="/" class="hover:underline">Vasıta</a> <span class="text-gray-400">›</span>
                <a href="/?category={{ $kategoriSlug }}" class="hover:underline text-[#3b5998]">{{ $kategoriAd }}</a> <span class="text-gray-400">›</span>
                @if($marka) <span class="text-gray-600 hover:underline cursor-pointer">{{ $marka }}</span> <span class="text-gray-400">›</span> @endif
                @if($model) <span class="text-gray-600 hover:underline cursor-pointer">{{ $model }}</span> @endif
            </nav>
        </div>

        <div class="p-6">
            <h1 class="text-xl font-black text-[#111] mb-6 uppercase tracking-wide border-b border-gray-100 pb-2">{{ $listing->title }}</h1>

            <div class="flex gap-8 items-start">
                
                {{-- SOL KOLON: GALERİ -> SATICI KUTUSU -> ALT BUTONLAR --}}
                <div class="w-[55%] flex flex-col">
                    
                    {{-- 1. GALERİ --}}
                    <div class="border border-[#e5e7eb] p-1.5 bg-white rounded-md shadow-sm">
                        <div class="swiper mainSwiper w-full h-[380px] bg-[#f8f9fa] relative group rounded border border-gray-200">
                            <div class="swiper-wrapper">
                                @if($listing->images && $listing->images->count() > 0)
                                    @foreach($listing->images as $img)
                                        @php $dogruYol = str_replace('public/', '', $img->image_path); @endphp
                                        <div class="swiper-slide flex justify-center items-center h-full bg-white">
                                            <a href="{{ asset('storage/' . $dogruYol) }}" data-fancybox="ilan-galerisi" data-caption="{{ $listing->title }}" class="w-full h-full flex justify-center items-center cursor-zoom-in">
                                                <img src="{{ asset('storage/' . $dogruYol) }}" class="max-h-full max-w-full object-contain">
                                            </a>
                                        </div>
                                    @endforeach
                                @elseif($listing->image)
                                    @php $dogruTekYol = str_replace('public/', '', $listing->image); @endphp
                                    <div class="swiper-slide flex justify-center items-center h-full bg-white">
                                        <a href="{{ asset('storage/' . $dogruTekYol) }}" data-fancybox="ilan-galerisi" data-caption="{{ $listing->title }}" class="w-full h-full flex justify-center items-center cursor-zoom-in">
                                            <img src="{{ asset('storage/' . $dogruTekYol) }}" class="max-h-full max-w-full object-contain">
                                        </a>
                                    </div>
                                @else
                                    <div class="swiper-slide flex justify-center items-center h-full text-gray-400 font-bold">📸 Fotoğraf Yok</div>
                                @endif
                            </div>
                            <div class="swiper-button-next opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="swiper-button-prev opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>

                        {{-- KÜÇÜK FOTOĞRAFLAR --}}
                        @if(($listing->images && $listing->images->count() > 0) || $listing->image)
                            <div class="swiper thumbSwiper w-full h-[65px] mt-2">
                                <div class="swiper-wrapper">
                                    @if($listing->images && $listing->images->count() > 0)
                                        @foreach($listing->images as $img)
                                            @php $dogruKucukYol = str_replace('public/', '', $img->image_path); @endphp
                                            <div class="swiper-slide bg-gray-50 flex items-center justify-center overflow-hidden">
                                                <img src="{{ asset('storage/' . $dogruKucukYol) }}" class="w-full h-full object-cover">
                                            </div>
                                        @endforeach
                                    @else
                                        @php $dogruKucukYol = str_replace('public/', '', $listing->image); @endphp
                                        <div class="swiper-slide bg-gray-50 flex items-center justify-center overflow-hidden">
                                            <img src="{{ asset('storage/' . $dogruKucukYol) }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- 2. SATICI KUTUSU --}}
                    <div class="mt-5 border border-[#e5e7eb] bg-[#fdfdfd] p-5 rounded-lg shadow-sm">
                        <div class="text-[11px] text-gray-400 font-bold mb-3 uppercase tracking-wider">SATICI BİLGİLERİ</div>
                        
                        @php
                            $ilanSahibi = $listing->user;
                            $asilsatici = $ilanSahibi ? $ilanSahibi->getBoss() : null;
                            $saticiAdi = $asilsatici ? ($asilsatici->isCorporate() ? $asilsatici->company_name : $asilsatici->name) : 'Bilinmeyen Satıcı';
                            $nameParts = explode(' ', $saticiAdi);
                            $initials = isset($nameParts[1]) ? mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1) : mb_substr($nameParts[0], 0, 2);
                        @endphp

                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-12 h-12 bg-[#3b5998] text-white rounded-full flex items-center justify-center font-bold text-lg uppercase relative shadow-sm overflow-hidden shrink-0">
                                @if($asilsatici && $asilsatici->store_logo)
                                    <img src="{{ asset('storage/' . $asilsatici->store_logo) }}" class="w-full h-full object-cover">
                                @elseif($asilsatici && $asilsatici->avatar)
                                    <img src="{{ asset('storage/' . $asilsatici->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    {{ mb_strtoupper($initials) }}
                                @endif
                                
                                @if($asilsatici && $asilsatici->is_verified)
                                    <span class="absolute -bottom-1 -right-1 bg-white rounded-full p-0.5 z-10" title="Onaylı Satıcı">
                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </span>
                                @endif
                            </div>
                            
                            <div>
                                <a href="{{ route('seller.profile', $asilsatici->id ?? 1) }}" class="font-bold text-[#1d2a5b] hover:text-[#3b5998] hover:underline transition text-[15px] align-middle">
                                    {{ $saticiAdi }}
                                </a>
                                
                                @if($asilsatici && $asilsatici->isCorporate())
                                    <div class="text-[9px] bg-blue-100 text-[#1d2a5b] font-bold px-1.5 py-0.5 rounded inline-block ml-1 border border-blue-200 align-middle">
                                        🏢 Kurumsal
                                    </div>
                                @endif

                                <div class="text-[12px] text-green-600 font-extrabold mt-1 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                    {{ $asilsatici && $asilsatici->created_at ? $asilsatici->created_at->translatedFormat('F Y') . '\'den beri üye' : 'Onaylı Satıcı' }}
                                </div>
                                <div class="text-[11px] font-bold text-green-500 mt-1 flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span> Şu an aktif
                                </div>
                            </div>
                        </div>
                        
                        @if($ilanSahibi && $ilanSahibi->isEmployee())
                            <div class="bg-[#f7f9fc] border border-[#d8dfea] rounded p-2.5 mb-4 flex items-center gap-2.5 shadow-sm">
                                <div class="bg-white p-1.5 rounded-full shadow-sm border border-gray-100 shrink-0">
                                    <span class="text-sm">👔</span>
                                </div>
                                <div>
                                    <div class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">İlgili Satış Danışmanı</div>
                                    <div class="text-[#3b5998] font-black text-xs">{{ $ilanSahibi->name }}</div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="flex flex-col gap-2">
                            @php
                                $rawPhone = $asilsatici->phone ?? '';
                                $wpPhone = $rawPhone ? '90' . ltrim(preg_replace('/[^0-9]/', '', $rawPhone), '0') : '';
                            @endphp

                            <a href="https://api.whatsapp.com/send?phone={{ $wpPhone }}&text=Merhaba, Satış Meydanı'ndaki %23{{ $listing->id + 100000 }} numaralı '{{ urlencode($listing->title) }}' ilanınız için yazıyorum." target="_blank" class="flex items-center justify-center gap-2 w-full text-center bg-[#25D366] hover:bg-[#1DA851] text-white font-bold py-2.5 px-4 rounded transition shadow-sm text-sm {{ !$wpPhone ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zM12.16 8.547a1.21 1.21 0 0 1-.328.762l-.03.033c-.114.116-.24.238-.372.36l-.035.034a.16.16 0 0 0-.012.02l-.008.01a.36.36 0 0 1-.06.07l-.025.027a.55.55 0 0 1-.09.08l-.023.018a1.2 1.2 0 0 1-.3.17c-.1.043-.2.083-.302.12a2.3 2.3 0 0 1-.338.093c-.11.023-.22.042-.333.056a2.9 2.9 0 0 1-.365.032c-.122.004-.243.006-.364.004h-.01c-.12.001-.241 0-.361-.003a2.9 2.9 0 0 1-.36-.027 2.3 2.3 0 0 1-.33-.064 1.2 1.2 0 0 1-.296-.104 1.2 1.2 0 0 1-.26-.14l-.02-.016a1.2 1.2 0 0 1-.132-.12l-.014-.015a.55.55 0 0 1-.08-.092l-.013-.017a.36.36 0 0 1-.044-.075l-.006-.013a.16.16 0 0 0-.01-.027l-.01-.03c-.027-.11-.06-.23-.082-.36a3.5 3.5 0 0 1-.04-.412c-.004-.143 0-.288.013-.435a3.5 3.5 0 0 1 .054-.42c.026-.134.062-.27.1-.408l.012-.036a.16.16 0 0 0 .01-.03l.01-.035a.36.36 0 0 1 .066-.106l.016-.018a.55.55 0 0 1 .116-.11l.018-.013a1.2 1.2 0 0 1 .325-.203c.12-.06.244-.117.37-.17a2.3 2.3 0 0 1 .414-.144c.145-.038.29-.07.436-.095a2.9 2.9 0 0 1 .465-.054c.156-.01.312-.014.468-.011h.01c.154-.002.308.001.463.007a2.9 2.9 0 0 1 .458.04 2.3 2.3 0 0 1 .407.108 1.2 1.2 0 0 1 .316.16 1.2 1.2 0 0 1 .28.212l.023.023a1.2 1.2 0 0 1 .158.188l.015.02a.55.55 0 0 1 .094.135l.013.022a.36.36 0 0 1 .046.096l.006.015a.16.16 0 0 0 .01.03l.01.036c.036.142.064.286.082.43a3.5 3.5 0 0 1 .032.443c.002.15-.002.3-.01.45a3.5 3.5 0 0 1-.038.442z"/></svg>
                                WhatsApp'tan Yaz
                            </a>
                            <a href="{{ route('seller.profile', $asilsatici->id ?? 1) }}" class="block w-full text-center bg-white border border-[#3b5998] text-[#3b5998] hover:bg-[#3b5998] hover:text-white font-bold py-2.5 px-4 rounded transition text-sm">Satıcının Tüm İlanları</a>
                        </div>
                    </div>

                    {{-- 3. ALT BUTONLAR --}}
                    <div class="flex items-center gap-3 mt-4">
                        <button onclick="copyListingLink()" id="copyBtn" class="flex-1 flex justify-center items-center gap-2.5 bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg shadow-sm hover:border-gray-400 transition-all text-[12px] font-bold">
                            <span id="copyIcon" class="text-base">🔗</span> <span id="copyText">İlan Linkini Kopyala</span>
                        </button>
                        
                        <form action="{{ route('listings.report', $listing->id ?? 0) }}" method="POST" class="inline flex-1" onsubmit="alert('İlan incelenmek üzere zabıta ekibine bildirilmiştir.');">
                            @csrf
                            <button type="submit" class="w-full flex justify-center items-center gap-2.5 bg-red-50 hover:bg-red-100 border border-red-200 text-red-600 px-4 py-2.5 rounded-lg shadow-sm transition-all text-[12px] font-bold">
                                <span class="text-base">⚠️</span> İlanı Şikayet Et
                            </button>
                        </form>
                    </div>

                </div>

                {{-- SAĞ KOLON: İLAN KÜNYESİ --}}
                <div class="w-[45%] flex flex-col">
                    
                    {{-- SAĞ ÜST BUTONLAR --}}
                    <div class="flex justify-end gap-3 mb-6">
                        <form action="{{ route('favorites.toggle', ['id' => $listing->id ?? 0]) }}" method="POST" class="flex items-center gap-0 shadow-sm rounded-full">
                            @csrf
                            @php $isFavorited = \App\Models\Favorite::where('user_id', Auth::id())->where('listing_id', $listing->id)->exists(); @endphp
                            
                            @if(!$isFavorited && $userFolders->count() > 0)
                                <select name="folder_id" class="border border-r-0 border-gray-300 text-gray-700 text-[11px] font-bold py-2 px-2 rounded-l-full outline-none focus:border-red-400 h-[34px] bg-gray-50 cursor-pointer">
                                    <option value="">📁 Tümü</option>
                                    @foreach($userFolders as $uf)
                                        <option value="{{ $uf->id }}">{{ $uf->name }}</option>
                                    @endforeach
                                </select>
                            @endif

                            <button type="submit" class="flex items-center justify-center px-4 py-2 {{ !$isFavorited && $userFolders->count() > 0 ? 'rounded-r-full border-l-0' : 'rounded-full' }} border text-[12px] font-bold transition-all h-[34px] {{ $isFavorited ? 'bg-red-50 border-red-300 text-red-600 hover:bg-red-100' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-red-500 group' }}">
                                <span class="group-hover:scale-110 transition-transform mr-1">{{ $isFavorited ? '❤️' : '⭐' }}</span> {{ $isFavorited ? 'Favorilerden Çıkar' : 'Ekle' }}
                            </button>
                        </form>

                        <form action="{{ route('compare.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                            @php $isCompared = in_array($listing->id, session()->get('compare', [])); @endphp
                            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-full border text-[12px] font-bold transition-all shadow-sm h-[34px] {{ $isCompared ? 'bg-blue-50 border-blue-300 text-blue-600' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-400 hover:shadow-md group' }}" {{ $isCompared ? 'disabled' : '' }}>
                                <span class="group-hover:scale-110 transition-transform">⚖️</span> {{ $isCompared ? 'Karşılaştırmada' : 'Karşılaştır' }}
                            </button>
                        </form>
                    </div>

                    {{-- FİYAT VE SİTE İÇİ MESAJ GÖNDER BUTONU --}}
                    <div class="mb-4 pb-4 border-b border-[#e5e7eb] flex justify-between items-center gap-4">
                        <div class="flex flex-col">
                            <div class="text-[#20519a] font-black text-3xl tracking-tight flex items-baseline gap-1">
                                {{ number_format($listing->price, 0, ',', '.') }} <span class="text-xl font-bold">TL</span>
                            </div>
                            
                            @php
                                $gunFarki = $listing->created_at ? $listing->created_at->diffInDays(now()) : 0;
                                $favoriSayisi = \App\Models\Favorite::where('listing_id', $listing->id)->count();
                                $indirimBeklentisi = ($gunFarki >= 10 && $favoriSayisi >= 2);
                            @endphp
                            
                            @if($indirimBeklentisi)
                                <div class="mt-1.5 text-orange-600 font-extrabold text-[11px] flex items-center gap-1.5 bg-orange-50 border border-orange-200 px-2 py-1 rounded-md w-max shadow-sm animate-pulse" title="Bu ilan uzun süredir yayında ve takip ediliyor, satıcı fiyatı düşürebilir.">
                                    🔥 Algoritma Tahmini: Yakında indirime gidebilir
                                </div>
                            @endif
                        </div>
                        
                        @auth
                            @if(Auth::id() !== $listing->user_id)
                                <form action="{{ route('chat.start', $listing->id) }}" method="POST" class="inline m-0 p-0">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2.5 bg-gradient-to-r from-[#1d2a5b] to-[#3b5998] text-white text-[14px] font-black px-6 py-3 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                        💬 Site Üzerinden Mesaj
                                    </button>
                                </form>
                            @else
                                <button disabled class="flex items-center gap-2 bg-gray-200 text-gray-500 text-[14px] font-bold px-6 py-3 rounded-lg cursor-not-allowed">
                                    🔒 Kendi İlanınız
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-2.5 bg-gradient-to-r from-[#1d2a5b] to-[#3b5998] text-white text-[14px] font-black px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all">
                                💬 Giriş Yap ve Mesaj At
                            </a>
                        @endauth
                    </div>

                    {{-- Konum --}}
                    <div class="mb-4 text-[#333] text-[14px] font-bold flex items-center gap-2 border-b border-dotted border-[#ccc] pb-3">
                        📍 <a href="http://maps.google.com/?q={{ urlencode($listing->location) }}" target="_blank" class="hover:text-[#3b5998] hover:underline">{{ $listing->location }}</a>
                    </div>

                    {{-- Bilgi Tablosu --}}
                    <table class="w-full info-table mt-2">
                        <tbody>
                            <tr>
                                <td>İlan No</td>
                                <td class="text-[#dc2626] font-black text-sm">{{ $listing->id + 100000 }}</td>
                            </tr>
                            <tr>
                                <td>İlan Tarihi</td>
                                <td>{{ $listing->created_at ? $listing->created_at->translatedFormat('d F Y') : 'Belirtilmemiş' }}</td>
                            </tr>
                            @if($marka)
                            <tr>
                                <td>Marka</td>
                                <td>{{ $marka }}</td>
                            </tr>
                            @endif
                            @if($model)
                            <tr>
                                <td>Seri / Model</td>
                                <td>{{ $model }}</td>
                            </tr>
                            @endif

                            @if(isset($listingFeatures) && $listingFeatures->count() > 0)
                                @foreach($listingFeatures as $feature)
                                    @php
                                        $displayValue = $feature->value;
                                        if(str_starts_with($displayValue, '[') && str_ends_with($displayValue, ']')) {
                                            $arr = json_decode($displayValue, true);
                                            if(is_array($arr)) $displayValue = implode(', ', $arr);
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $feature->name }}</td>
                                        <td>{{ $displayValue }}</td>
                                    </tr>
                                @endforeach
                            @endif

                            @if(!empty($listing->details) && is_array($listing->details))
                                @foreach($listing->details as $soru => $cevap)
                                    @if(!empty($cevap) && strtolower($soru) !== 'marka' && strtolower($soru) !== 'model')
                                        <tr>
                                            <td class="capitalize">{{ str_replace('_', ' ', $soru) }}</td>
                                            <td>{{ $cevap }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 🚀 SEKMELER (TABS) ALANI --}}
        <div class="mt-6 px-6 border-b border-[#1d2a5b] flex gap-1 bg-[#f9f9f9] pt-3 rounded-t-sm" id="tabContainer">
            <div class="shb-tab active" data-target="tab-detay">İlan Detayları</div>
            <div class="shb-tab inactive" data-target="tab-konum">Konumu</div>
            <div class="shb-tab inactive" data-target="tab-teknik">Teknik Özellikler</div>
        </div>

        {{-- 🚀 İÇERİK ALANLARI --}}
        <div class="p-8 bg-white min-h-[200px] rounded-b-md relative">
            
            {{-- TAB 1: DETAYLAR --}}
            <div id="tab-detay" class="tab-content block">
                <div class="text-[#333] text-[15px] leading-relaxed whitespace-pre-wrap font-sans">{!! nl2br(e($listing->description)) !!}</div>
            </div>

            {{-- TAB 2: HARİTA (KONUM) --}}
            <div id="tab-konum" class="tab-content hidden">
                <div class="flex items-center gap-2 mb-4 font-bold text-gray-700 text-lg border-b pb-2">
                    <span class="text-xl">📍</span> İlanın Konumu: <span class="text-[#1d2a5b]">{{ $listing->location }}</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-2 rounded shadow-inner">
                    {{-- Harita Motoru Buraya Oturacak --}}
                    <div id="leaflet-map" class="w-full h-[450px] rounded relative z-10"></div>
                </div>
                <div class="mt-3 text-xs text-gray-400 font-medium text-right">* Konum işaretleri sistem tarafından il/ilçe bazlı otomatik yerleştirilmektedir.</div>
            </div>

            {{-- TAB 3: TEKNİK ÖZELLİKLER --}}
            <div id="tab-teknik" class="tab-content hidden">
                <div class="text-gray-500 italic text-center py-10 border-2 border-dashed border-gray-200 rounded-lg">
                    Bu ilan için detaylı teknik özellik tablosu girilmemiştir.
                </div>
            </div>

        </div>
    </div>

    {{-- SORU CEVAP MODÜLÜ --}}
    <div class="max-w-[1100px] mx-auto mt-6 bg-white border border-[#ccc] shadow-sm rounded-md overflow-hidden">
        <div class="font-bold text-[#1d2a5b] text-[15px] p-5 border-b border-[#ccc] flex items-center gap-2 bg-[#f9f9f9]">
            💬 Satıcıya Sorulan Sorular <span class="text-gray-500 font-normal text-sm">({{ $listing->questions->count() ?? 0 }})</span>
        </div>
        <div class="p-6">
            @if(isset($listing->questions) && $listing->questions->count() > 0)
                <div class="space-y-4 mb-6">
                    @foreach($listing->questions as $soru)
                        <div class="border-b border-gray-100 pb-4">
                            <div class="flex gap-2 items-start">
                                <span class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded text-xs font-bold mt-0.5">Soru</span>
                                <span class="text-[14px] text-gray-800 font-medium">{{ $soru->question }}</span>
                            </div>
                            <div class="text-[11px] text-gray-400 mt-1 ml-12">
                                @php
                                    $saranAd = explode(' ', $soru->user->name);
                                    $gizliAd = mb_substr($saranAd[0], 0, 1) . '*** ' . (isset($saranAd[1]) ? mb_substr($saranAd[1], 0, 1) . '***' : '');
                                @endphp
                                {{ $gizliAd }} • {{ $soru->created_at->format('d.m.Y H:i') }}
                            </div>

                            @if($soru->answer)
                                <div class="flex gap-2 items-start mt-3 ml-4">
                                    <span class="bg-green-50 text-green-600 border border-green-200 px-2 py-0.5 rounded text-xs font-bold mt-0.5">Cevap</span>
                                    <span class="text-[14px] text-gray-700">{{ $soru->answer }}</span>
                                </div>
                                <div class="text-[11px] text-gray-400 mt-1 ml-16 font-semibold">Satıcı • {{ $soru->updated_at->format('d.m.Y H:i') }}</div>
                            @else
                                @auth
                                    @if(Auth::id() === $listing->user_id)
                                        <form action="{{ route('questions.reply', $soru->id) }}" method="POST" class="mt-3 ml-12">
                                            @csrf
                                            <div class="flex gap-2">
                                                <input type="text" name="answer" required placeholder="Bu soruya cevap ver..." class="border border-gray-300 rounded px-3 py-1.5 text-sm w-2/3 focus:outline-none focus:border-[#3b5998]">
                                                <button type="submit" class="bg-[#1d2a5b] text-white px-4 py-1.5 text-sm font-bold rounded hover:bg-[#3b5998] transition">Yanıtla</button>
                                            </div>
                                        </form>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-gray-500 text-sm py-6">İlana henüz soru sorulmamış. İlk soran sen ol!</div>
            @endif

            @auth
                @if(Auth::id() !== $listing->user_id)
                    <form action="{{ route('questions.store', $listing->id) }}" method="POST" class="mt-4 border border-[#e5e7eb] p-5 rounded-md bg-[#fdfdfd]">
                        @csrf
                        <div class="font-bold text-[#1d2a5b] text-[14px] mb-3">Satıcıya Soru Sor</div>
                        <textarea name="question" rows="2" required placeholder="İlan hakkında merak ettiklerinizi buraya yazın..." class="w-full border border-gray-300 rounded p-3 text-sm mb-3 resize-none focus:outline-none focus:border-[#3b5998]"></textarea>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">Sorunuz diğer kullanıcılara isminiz gizlenerek gösterilir.</span>
                            <button type="submit" class="bg-[#ff8a00] text-white px-6 py-2 font-bold text-sm rounded hover:bg-[#e67a00] transition shadow-sm">Soruyu Gönder</button>
                        </div>
                    </form>
                @endif
            @endauth
        </div>
    </div>

    {{-- BENZER İLANLAR --}}
    @if(isset($similarListings) && $similarListings->count() > 0)
        <div class="max-w-[1100px] mx-auto mt-10 mb-10 pb-10">
            <h2 class="text-[18px] font-extrabold text-[#1d2a5b] mb-5">İlgilenebileceğiniz Diğer İlanlar</h2>
            <div class="grid grid-cols-4 gap-5">
                @foreach($similarListings as $similar)
                    <a href="{{ route('listings.show', $similar->id) }}" class="bg-white border border-[#e5e7eb] p-1.5 block hover:border-[#3b5998] hover:shadow-lg transition-all duration-300 rounded overflow-hidden">
                        <div class="h-36 bg-gray-100 overflow-hidden mb-2 rounded-sm relative group">
                            @php $yolBenzer = str_replace('public/', '', $similar->image); @endphp
                            <img src="{{ $similar->image ? asset('storage/' . $yolBenzer) : 'https://via.placeholder.com/300x200?text=Resim+Yok' }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                        <div class="px-1">
                            <div class="text-[#3b5998] font-bold text-[12px] h-8 overflow-hidden leading-tight mt-1">{{ $similar->title }}</div>
                            <div class="text-[#dc2626] font-black text-[15px] mt-2 mb-1">{{ number_format($similar->price, 0, ',', '.') }} TL</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    
    {{-- 🚀 LEAFLET.JS HARİTA MOTORU --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script>
        function copyListingLink() {
            const link = window.location.href; 
            const btnText = document.getElementById('copyText');
            const btnIcon = document.getElementById('copyIcon');
            const btn = document.getElementById('copyBtn');

            navigator.clipboard.writeText(link).then(() => {
                const originalText = btnText.innerText;
                const originalIcon = btnIcon.innerText;
                btnText.innerText = "Kopyalandı!";
                btnIcon.innerText = "✅";
                btn.classList.add('bg-green-50', 'text-green-600', 'border-green-200');
                
                setTimeout(() => { 
                    btnText.innerText = originalText; 
                    btnIcon.innerText = originalIcon;
                    btn.classList.remove('bg-green-50', 'text-green-600', 'border-green-200');
                }, 2000);
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Swiper ve Fancybox Ayarları
            var thumbSwiper = new Swiper(".thumbSwiper", { spaceBetween: 8, slidesPerView: 6, freeMode: true, watchSlidesProgress: true, });
            var mainSwiper = new Swiper(".mainSwiper", { spaceBetween: 10, navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }, thumbs: { swiper: thumbSwiper }, grabCursor: true, });
            Fancybox.bind('[data-fancybox="ilan-galerisi"]', { compact: true, dragToClose: false, animated: false });

            // 🚀 TAB (SEKME) VE HARİTA MANTIĞI
            let map;
            let mapInitialized = false;

            function initLeafletMap() {
                if (mapInitialized) return;
                
                // İlanın Konum Metnini Al (Örn: Akhisar, Manisa)
                const locationQuery = "{{ $listing->location }}";
                
                // Haritayı oluştur (Başlangıçta Türkiye'yi ortalasın)
                map = L.map('leaflet-map').setView([39.92077, 32.85411], 6);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                // Konumu Koordinata Çeviren Açık Kaynak API İstemi (Zeki Arama Motoru)
                if (locationQuery && locationQuery.trim() !== '') {
                    
                    // Adresi virgüllerden böl (Örn: ["Denizli", " Pamukkale", " Kınıklı Mah."])
                    let parts = locationQuery.split(',');
                    // "Mah." kısaltmasını "Mahallesi" yap ki harita anlasın
                    let cleanQuery = locationQuery.replace('Mah.', 'Mahallesi');

                    // Asenkron Arama Fonksiyonu
                    async function findLocation() {
                        try {
                            let data = [];
                            let zoomLevel = 15; // Mahalleyse çok yaklaş
                            
                            // 1. ADIM: Tam adresi bulmayı dene
                            let res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cleanQuery)}`);
                            data = await res.json();

                            // 2. ADIM: Bulamazsa SADECE İL VE İLÇE ara (Örn: Denizli, Pamukkale)
                            if (data.length === 0 && parts.length >= 2) {
                                let cityDistrict = parts[0].trim() + ', ' + parts[1].trim();
                                res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cityDistrict)}`);
                                data = await res.json();
                                zoomLevel = 13; // Sadece ilçe ise biraz uzaklaş
                            }

                            // 3. ADIM: Hala bulamazsa SADECE İL ara (Örn: Denizli)
                            if (data.length === 0 && parts.length >= 1) {
                                let cityOnly = parts[0].trim();
                                res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cityOnly)}`);
                                data = await res.json();
                                zoomLevel = 11; // Sadece il ise daha da uzaklaş (Şehri tepeden gör)
                            }

                            // SONUÇ: Bulunan en yakın koordinata pini at!
                            if (data && data.length > 0) {
                                const lat = data[0].lat;
                                const lon = data[0].lon;
                                
                                // SVG Özel Kırmızı Pin
                                const svgPin = L.divIcon({
                                    html: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#dc2626" width="48px" height="48px" style="filter: drop-shadow(2px 4px 4px rgba(0,0,0,0.5)); margin-top:-24px; margin-left:-12px;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>`,
                                    className: "custom-svg-pin",
                                    iconSize: [48, 48],
                                    iconAnchor: [24, 48],
                                    popupAnchor: [0, -48]
                                });
                                
                                map.setView([lat, lon], zoomLevel);
                                L.marker([lat, lon], {icon: svgPin}).addTo(map)
                                 .bindPopup(`<div style="text-align:center;"><b>{{ $listing->title }}</b><br><span style="color:#666; font-size:11px;">📍 ${locationQuery}</span></div>`)
                                 .openPopup();
                            }
                        } catch(e) {
                            console.log("Harita API Hatası:", e);
                        }
                    }
                    
                    // Motoru çalıştır
                    findLocation();
                }
                

                mapInitialized = true;
            }

            // Sekmelere Tıklama Olayı Dinleyicisi
            const tabs = document.querySelectorAll('.shb-tab');
            const contents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Tüm sekmelerden aktif rengi kaldır
                    tabs.forEach(t => { t.classList.remove('active'); t.classList.add('inactive'); });
                    // Tıklanan sekmeyi aktif yap
                    this.classList.add('active'); this.classList.remove('inactive');

                    // Tüm içerikleri gizle
                    contents.forEach(c => { c.classList.remove('block'); c.classList.add('hidden'); });
                    
                    // Sadece tıklanan sekmenin içeriğini göster
                    const targetId = this.getAttribute('data-target');
                    const targetContent = document.getElementById(targetId);
                    targetContent.classList.remove('hidden');
                    targetContent.classList.add('block');

                    // EĞER AÇILAN SEKME "KONUM" İSE HARİTAYI ÇALIŞTIR
                    if (targetId === 'tab-konum') {
                        initLeafletMap();
                        // Haritanın gizli div içinden çıkarken boyutunu şaşırmaması için boyut güncellemesi
                        if (map) {
                            setTimeout(() => { map.invalidateSize(); }, 200);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>