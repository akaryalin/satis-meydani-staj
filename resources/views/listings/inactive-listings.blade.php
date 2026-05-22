<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayından Kalkanlar - Satış Meydanı</title>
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
                    <li><a href="{{ route('listings.my') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Yayındaki İlanlarım</a></li>
                    <li><a href="{{ route('listings.inactive') }}" class="block px-4 py-3 border-b text-[#3B5999] font-bold bg-blue-50 border-l-4 border-[#3B5999] transition">Yayından Kalkanlar</a></li>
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

        {{-- SAĞ İÇERİK (Pasif İlanlar Tablosu) --}}
        <div class="w-3/4 bg-white border border-[#d8dfea] rounded shadow-sm p-6">
            <h2 class="text-xl font-bold text-[#1d2a5b] mb-4 border-b pb-2">Yayından Kalkan (Pasif) İlanlarım</h2>

            @if($listings->isEmpty())
                <div class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-3">📭</div>
                    Şu an yayından kaldırılmış bir ilanınız bulunmuyor.
                </div>
            @else
                <table class="w-full text-left text-sm border-collapse opacity-75">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-300">
                            <th class="p-3 font-bold text-gray-600">Fotoğraf</th>
                            <th class="p-3 font-bold text-gray-600">İlan Başlığı</th>
                            <th class="p-3 font-bold text-gray-600">Fiyat</th>
                            <th class="p-3 font-bold text-gray-600 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listings as $listing)
                        <tr class="border-b bg-gray-50">
                            <td class="p-3 w-24">
                                @if($listing->image)
                                    <img src="{{ asset('storage/' . $listing->image) }}" class="w-20 h-16 object-cover rounded border grayscale">
                                @else
                                    <div class="w-20 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 rounded border">Resim Yok</div>
                                @endif
                            </td>
                            <td class="p-3 font-bold text-gray-500 line-through">
                                {{ $listing->title }}
                            </td>
                            <td class="p-3 font-bold text-gray-500">{{ number_format($listing->price, 0, ',', '.') }} TL</td>
                            <td class="p-3 text-center space-y-1 w-32">
                                <form action="{{ route('listings.toggleStatus', $listing->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-[#3B5999] text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-[#29487d] w-full shadow-sm mb-1 transition">Yeniden Yayına Al</button>
                                </form>
                                <form action="{{ route('listings.destroy', $listing->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Kalıcı olarak silinecek, emin misin?')" class="bg-[#dd4b39] text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-[#c53727] w-full shadow-sm transition">Tamamen Sil</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

    {{-- KÜRESEL RADAR MİMARİSİ --}}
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