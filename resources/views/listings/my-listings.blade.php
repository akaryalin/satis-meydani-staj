<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayındaki İlanlarım - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#edf0f5] font-sans pb-10" data-user-id="{{ Auth::id() ?? '' }}">

    @include('navbar')

    @php
        $unreadMessages = 0;
        if(Auth::check()) {
            $unreadMessages = \App\Models\Message::where('is_read', false)
                ->where('user_id', '!=', Auth::id())
                ->whereHas('conversation', function($query) {
                    $query->where('sender_id', Auth::id())
                          ->orWhere('receiver_id', Auth::id());
                })->count();
        }
    @endphp

    <div class="max-w-6xl mx-auto mt-8 flex gap-6">
        
        {{-- STANDART SOL MENÜ (Tüm sayfalarda aynı) --}}
        <div class="w-1/4">
            <div class="bg-white border border-[#d8dfea] rounded shadow-sm">
                <div class="bg-[#f7f9fc] px-4 py-3 border-b font-bold text-[#1d2a5b]">Bana Özel</div>
                <ul class="text-sm">
                    <li><a href="{{ route('listings.my') }}" class="block px-4 py-3 border-b text-[#3B5999] font-bold bg-blue-50 border-l-4 border-[#3B5999] transition">Yayındaki İlanlarım</a></li>
                    <li><a href="{{ route('listings.inactive') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Yayından Kalkanlar</a></li>
                    <li><a href="{{ route('favorites.index') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Favori İlanlarım</a></li>
                    
                    <li>
                        <a href="{{ route('chat.index') }}" class="flex justify-between items-center px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">
                            <span>Mesajlarım</span>
                            <span id="sidebar-mesaj-sayaci" class="{{ $unreadMessages > 0 ? '' : 'hidden' }} bg-red-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">
                                {{ $unreadMessages }}
                            </span>
                        </a>
                    </li>
                    
                    <li><a href="{{ route('profile') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Profil Bilgilerim</a></li>

                    @if(Auth::user()->isCorporate())
                        <li>
                            <a href="{{ route('corporate.dashboard') }}" class="block px-4 py-3 text-orange-600 font-bold hover:bg-orange-50 transition flex items-center gap-2">
                                <i class="fas fa-store"></i> Mağaza Yönetim Paneli
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- SAĞ İÇERİK (Yayındaki İlanlar Tablosu) --}}
        <div class="w-3/4 bg-white border border-[#d8dfea] rounded shadow-sm p-6">
            
            <div class="flex justify-between items-center border-b pb-4 mb-6">
                <h2 class="text-2xl font-bold text-[#1d2a5b]">Yayındaki İlanlarım</h2>
                <a href="{{ route('listings.create') }}" class="bg-[#ffe838] text-black font-bold py-2 px-6 rounded-sm border border-[#dcb808] hover:bg-[#ffd600] shadow-sm transition">Yeni İlan Ver</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 font-bold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($listings->isEmpty())
                <div class="text-center py-12 text-gray-500 bg-gray-50 rounded border border-dashed border-gray-300">
                    <div class="text-5xl mb-4">📦</div>
                    <div class="text-lg font-bold text-[#1d2a5b] mb-2">Şu an yayında olan ilanınız bulunmuyor.</div>
                    <p class="text-sm mb-6">Hemen bir ilan verin ve binlerce alıcıya ulaşın.</p>
                </div>
            @else
                
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="bg-[#f7f9fc] border border-[#d8dfea] p-4 rounded flex items-center gap-4">
                        <div class="text-4xl">📦</div>
                        <div>
                            <div class="text-2xl font-black text-[#1d2a5b]">{{ $listings->count() }}</div>
                            <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Aktif İlan</div>
                        </div>
                    </div>
                    <div class="bg-[#f0fdf4] border border-[#bbf7d0] p-4 rounded flex items-center gap-4">
                        <div class="text-4xl">👁️</div>
                        <div>
                            <div class="text-2xl font-black text-[#15803d]">{{ $listings->sum('views') }}</div>
                            <div class="text-[10px] font-bold text-green-700 uppercase tracking-wider">Toplam Görüntülenme</div>
                        </div>
                    </div>
                    <div class="bg-[#fef2f2] border border-[#fecaca] p-4 rounded flex items-center gap-4">
                        <div class="text-4xl">❤️</div>
                        <div>
                            <div class="text-2xl font-black text-[#b91c1c]">{{ $listings->sum('favorites_count') }}</div>
                            <div class="text-[10px] font-bold text-red-700 uppercase tracking-wider">Toplam Favori</div>
                        </div>
                    </div>
                </div>

                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-[#f7f9fc] border-y border-[#d8dfea]">
                            <th class="p-3 font-bold text-gray-600 w-24">Fotoğraf</th>
                            <th class="p-3 font-bold text-gray-600">İlan Bilgileri & İstatistikler</th>
                            <th class="p-3 font-bold text-gray-600">Fiyat</th>
                            <th class="p-3 font-bold text-gray-600">Tarih</th>
                            <th class="p-3 font-bold text-gray-600 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listings as $listing)
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition {{ $listing->is_showcase ? 'bg-yellow-50/30' : '' }}">
                            
                            <td class="p-3">
                                @if($listing->image)
                                    <img src="{{ asset('storage/' . $listing->image) }}" class="w-20 h-16 object-cover rounded border border-gray-300 shadow-sm">
                                @else
                                    <div class="w-20 h-16 bg-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-400 rounded border border-gray-300">Resim Yok</div>
                                @endif
                            </td>
                            
                            <td class="p-3">
                                <a href="{{ route('listings.show', $listing->slug) }}" class="font-bold text-[#3B5999] hover:underline text-[15px] block mb-1 truncate w-48">{{ $listing->title }}</a>
                                <div class="text-xs text-gray-500 mb-2">İlan No: <span class="text-red-500 font-bold">{{ 100000 + $listing->id }}</span></div>
                                
                                <div class="flex items-center gap-2">
                                    <span class="flex items-center gap-1 bg-gray-100 border border-gray-300 px-2 py-0.5 rounded text-[11px] font-bold text-gray-700" title="Görüntülenme">
                                        👁️ {{ $listing->views }}
                                    </span>
                                    <span class="flex items-center gap-1 bg-red-50 border border-red-200 px-2 py-0.5 rounded text-[11px] font-bold text-[#d32f2f]" title="Favoriye Ekleyenler">
                                        ❤️ {{ $listing->favorites_count }}
                                    </span>
                                </div>
                            </td>
                            
                            <td class="p-3 font-black text-[#d00] text-base align-middle">
                                {{ number_format($listing->price, 0, ',', '.') }} TL
                            </td>
                            
                            <td class="p-3 text-gray-500 text-xs font-bold align-middle">
                                {{ $listing->created_at->format('d.m.Y') }}
                            </td>
                            
                            <td class="p-3 text-center w-36 align-middle space-y-1.5">
                                
                                @if(!$listing->is_showcase)
                                    <a href="{{ route('payment.form', ['ad_id' => $listing->id]) }}" class="block bg-gradient-to-r from-yellow-400 to-yellow-500 text-yellow-900 px-2 py-1.5 rounded-sm text-[11px] font-bold hover:from-yellow-500 hover:to-yellow-600 w-full transition border border-yellow-600 shadow-sm flex items-center justify-center gap-1 text-center">
                                        ⭐ Öne Çıkar (100 TL)
                                    </a>
                                @else
                                    <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 px-2 py-1.5 rounded-sm text-[11px] font-bold w-full flex items-center justify-center gap-1 cursor-default shadow-inner">
                                        🌟 Vitrinde
                                    </div>
                                @endif

                                <a href="{{ route('listings.edit', $listing->id) }}" class="block bg-white border border-[#d8dfea] text-[#3b5998] px-3 py-1.5 rounded-sm text-xs font-bold hover:bg-[#f7f9fc] w-full transition text-center">Düzenle</a>

                                <form action="{{ route('listings.markAsSold', $listing->id) }}" method="POST" class="block w-full">
                                    @csrf
                                    <button type="submit" class="bg-[#3B5999] text-white px-3 py-1.5 rounded-sm text-xs font-bold hover:bg-[#29487d] w-full transition">Satıldı İşaretle</button>
                                </form>

                                <form action="{{ route('listings.toggleStatus', $listing->id) }}" method="POST" class="block w-full">
                                    @csrf
                                    <button type="submit" class="bg-[#f7f9fc] border border-[#d8dfea] text-red-600 px-3 py-1.5 rounded-sm text-xs font-bold hover:bg-red-50 w-full transition">Yayından Kaldır</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- KÜRESEL RADAR MİMARİSİ (Tüm Sayfalar İçin Ortak) --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const userId = document.body.getAttribute('data-user-id');
            if (userId && userId !== "") {
                let echoCheckInterval = setInterval(function() {
                    if (typeof window.Echo !== 'undefined') {
                        clearInterval(echoCheckInterval); 
                        window.Echo.private('user.' + userId)
                            .listen('MessageSent', (e) => {
                                const navSayac = document.getElementById('radar-mesaj-sayaci');
                                if (navSayac) {
                                    navSayac.classList.remove('hidden'); 
                                    navSayac.innerText = (parseInt(navSayac.innerText) || 0) + 1; 
                                }
                                const sideSayac = document.getElementById('sidebar-mesaj-sayaci');
                                if (sideSayac) {
                                    sideSayac.classList.remove('hidden'); 
                                    sideSayac.innerText = (parseInt(sideSayac.innerText) || 0) + 1; 
                                }
                            });
                    }
                }, 200); 
            }
        });
    </script>
</body>
</html>