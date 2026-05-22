<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favori İlanlarım - Satış Meydanı</title>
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
                    <li><a href="{{ route('listings.inactive') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Yayından Kalkanlar</a></li>
                    <li><a href="{{ route('favorites.index') }}" class="block px-4 py-3 border-b text-[#3B5999] font-bold bg-blue-50 border-l-4 border-[#3B5999] transition">Favori İlanlarım</a></li>
                    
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

        {{-- SAĞ İÇERİK (Favoriler Tablosu) --}}
        <div class="w-3/4 bg-white border border-[#d8dfea] rounded shadow-sm p-6 relative">
            <h2 class="text-xl font-bold text-[#1d2a5b] mb-4 border-b pb-2">Favori İlanlarım (🤍)</h2>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 font-bold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 🚀 YENİ: KLASÖRLERİM ÇUBUĞU (Tıklanabilir ve Filtrelenebilir) --}}
            <div class="mb-6 flex gap-2 overflow-x-auto pb-2 items-center">
                <a href="{{ route('favorites.index') }}" class="{{ !isset($activeFolder) ? 'bg-[#3b5998] text-white' : 'bg-[#f7f9fc] text-[#1d2a5b]' }} border border-[#d8dfea] px-4 py-2 rounded-full text-sm font-bold shadow-sm whitespace-nowrap transition">
                    🗂️ Tüm Favoriler
                </a>
                
                @if(isset($folders))
                    @foreach($folders as $folder)
                        <div class="flex items-center relative group">
                            <a href="{{ route('favorites.index', ['folder' => $folder->id]) }}" class="{{ isset($activeFolder) && $activeFolder == $folder->id ? 'bg-[#3b5998] text-white border-[#3b5998]' : 'bg-white text-[#3b5998] border-blue-200 hover:bg-blue-50' }} border px-4 py-2 pr-8 rounded-full text-sm font-bold shadow-sm flex items-center gap-2 whitespace-nowrap transition">
                                📁 {{ $folder->name }} 
                            </a>
                            <form action="{{ route('favorites.deleteFolder', $folder->id) }}" method="POST" class="absolute right-1" onsubmit="return confirm('Bu klasörü silmek istediğinize emin misiniz? (İçindeki ilanlar silinmez)')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 opacity-0 group-hover:opacity-100 flex items-center justify-center bg-red-50 rounded-full w-6 h-6 transition shadow-sm" title="Klasörü Sil">✖</button>
                            </form>
                        </div>
                    @endforeach
                @endif
                
                <form action="{{ route('favorites.createFolder') }}" method="POST" class="flex gap-1 ml-2 shrink-0">
                    @csrf
                    <input type="text" name="name" placeholder="Yeni Klasör Adı" required class="border border-gray-300 rounded-full px-3 py-1.5 text-[13px] outline-none w-36 focus:border-[#3b5998]">
                    <button type="submit" class="bg-[#1d2a5b] hover:bg-[#3b5998] text-white rounded-full px-3 py-1.5 text-sm font-bold transition shadow-sm">+</button>
                </form>
            </div>

            @if($favorites->isEmpty())
                <div class="text-center py-12 text-gray-500 border border-dashed border-gray-300 rounded bg-gray-50">
                    <div class="text-5xl mb-3">🤍</div>
                    Henüz favorilerinize eklediğiniz bir ilan bulunmuyor.<br><br>
                    <a href="/" class="bg-[#ffe838] text-black font-bold py-2 px-6 rounded border border-[#dcb808] hover:bg-[#ffd600] inline-block mt-4 shadow transition">İlanları Keşfet</a>
                </div>
            @else
                
                {{-- 🚀 TOPLU PAYLAŞIM (SEPET LİNKİ) ARAÇ ÇUBUĞU --}}
                <div id="shareActionBar" class="hidden flex justify-between items-center bg-blue-50 border border-blue-200 p-3 rounded mb-4 shadow-sm transition-all duration-300">
                    <div class="text-sm font-bold text-[#1d2a5b]">
                        <span id="selectedCount" class="text-white bg-[#3B5999] px-2 py-0.5 rounded-full mr-1">0</span> İlan Seçildi
                    </div>
                    <div class="flex gap-2 items-center">
                        <input type="text" id="shareLinkInput" readonly class="hidden border border-gray-300 rounded px-2 py-1.5 text-xs w-72 bg-white text-gray-600 outline-none focus:border-[#3B5999]">
                        <button id="generateShareLinkBtn" class="bg-gradient-to-r from-[#1d2a5b] to-[#3b5998] hover:from-[#3b5998] hover:to-[#29487d] text-white px-4 py-1.5 rounded text-xs font-bold transition flex items-center gap-1 shadow-sm">
                            🔗 Koleksiyon Linki Oluştur
                        </button>
                        <button id="copyShareLinkBtn" class="hidden bg-[#25D366] hover:bg-[#1DA851] text-white px-4 py-1.5 rounded text-xs font-bold transition flex items-center gap-1 shadow-sm">
                            📋 Kopyala
                        </button>
                    </div>
                </div>

                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-[#f7f9fc] border-b border-gray-300">
                            <th class="p-3 font-bold text-gray-600 w-10 text-center border-r border-gray-200">
                                <input type="checkbox" id="selectAll" class="w-4 h-4 text-[#3B5999] rounded border-gray-300 cursor-pointer">
                            </th>
                            <th class="p-3 font-bold text-gray-600">Fotoğraf</th>
                            <th class="p-3 font-bold text-gray-600">İlan Bilgileri</th>
                            <th class="p-3 font-bold text-gray-600">Fiyat</th>
                            <th class="p-3 font-bold text-gray-600 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($favorites as $favorite)
                        @php $listing = $favorite->listing; @endphp
                        
                        <tr class="border-b hover:bg-gray-50 transition {{ $listing->status == 'sold' ? 'opacity-60 bg-gray-100' : '' }}">
                            
                            <td class="p-3 text-center border-r border-gray-100">
                                <input type="checkbox" class="share-checkbox w-4 h-4 text-[#3B5999] rounded border-gray-300 cursor-pointer" value="{{ $listing->id }}" {{ $listing->status == 'sold' ? 'disabled' : '' }}>
                            </td>

                            <td class="p-3 w-24">
                                @if($listing->image)
                                    <img src="{{ asset('storage/' . $listing->image) }}" class="w-20 h-16 object-cover rounded border {{ $listing->status == 'sold' ? 'grayscale' : '' }}">
                                @else
                                    <div class="w-20 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 rounded border">Resim Yok</div>
                                @endif
                            </td>
                            <td class="p-3 font-bold text-[#3B5999]">
                                @if($favorite->folder)
                                    <span class="inline-block mb-1 bg-blue-100 text-[#3b5998] px-2 py-0.5 rounded text-[10px] font-bold border border-blue-200">
                                        📁 {{ $favorite->folder->name }}
                                    </span>
                                    <br>
                                @endif

                                <a href="{{ route('listings.show', $listing->slug) }}" class="hover:underline text-base {{ $listing->status == 'sold' ? 'line-through text-gray-500' : '' }}">
                                    {{ $listing->title }}
                                </a>
                                <div class="text-xs text-gray-500 font-normal mt-1">{{ $listing->location }}</div>
                                
                                @if($listing->status == 'sold')
                                    <span class="inline-block mt-1 bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-bold border border-red-200">Satıldı / Yayından Kalktı</span>
                                @endif
                            </td>
                            <td class="p-3 font-bold text-[#d00] text-base">{{ number_format($listing->price, 0, ',', '.') }} TL</td>
                            
                            <td class="p-3 text-center w-40 align-middle">
                                
                                <a href="{{ route('listings.show', $listing->slug) }}" class="block bg-[#3B5999] text-white px-3 py-1.5 rounded text-[11px] font-bold hover:bg-[#29487d] w-full shadow-sm mb-1 text-center transition">İlanı İncele</a>

                                @if(isset($folders) && $folders->count() > 0)
                                    <form action="{{ route('favorites.moveToFolder', $favorite->id) }}" method="POST" class="w-full mb-1">
                                        @csrf
                                        <select name="folder_id" onchange="this.form.submit()" class="w-full bg-white border border-[#d8dfea] text-gray-600 px-1 py-1.5 rounded text-[11px] font-bold cursor-pointer outline-none hover:border-[#3b5998]">
                                            <option value="">📁 Taşı...</option>
                                            <option value="">-- Tüm Favorilere Al --</option>
                                            @foreach($folders as $folder)
                                                <option value="{{ $folder->id }}" {{ $favorite->folder_id == $folder->id ? 'selected' : '' }}>
                                                    {{ $folder->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif

                                <form action="{{ route('favorites.toggle', $listing->id) }}" method="POST" class="block w-full">
                                    @csrf
                                    <button type="submit" class="bg-white text-red-500 border border-red-300 px-3 py-1.5 rounded text-[11px] font-bold hover:bg-red-50 w-full shadow-sm transition">Favoriden Çıkar</button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

    {{-- JAVASCRIPT: SEPET LİNKİ MOTORU --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllBtn = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.share-checkbox:not(:disabled)');
            const shareActionBar = document.getElementById('shareActionBar');
            const selectedCountText = document.getElementById('selectedCount');
            const generateLinkBtn = document.getElementById('generateShareLinkBtn');
            const copyLinkBtn = document.getElementById('copyShareLinkBtn');
            const linkInput = document.getElementById('shareLinkInput');

            function updateUI() {
                const checkedBoxes = document.querySelectorAll('.share-checkbox:checked');
                const count = checkedBoxes.length;
                
                selectedCountText.innerText = count;
                
                if(count > 0) {
                    shareActionBar.classList.remove('hidden');
                } else {
                    shareActionBar.classList.add('hidden');
                    linkInput.classList.add('hidden');
                    copyLinkBtn.classList.add('hidden');
                    generateLinkBtn.classList.remove('hidden');
                }
                
                if(selectAllBtn) {
                    selectAllBtn.checked = (count === checkboxes.length && checkboxes.length > 0);
                }
            }

            if(selectAllBtn) {
                selectAllBtn.addEventListener('change', function() {
                    checkboxes.forEach(cb => cb.checked = this.checked);
                    updateUI();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateUI);
            });

            if(generateLinkBtn) {
                generateLinkBtn.addEventListener('click', function() {
                    const selectedIds = Array.from(document.querySelectorAll('.share-checkbox:checked')).map(cb => cb.value);
                    if(selectedIds.length === 0) return;
                    
                    const collectionUrl = window.location.origin + '/koleksiyon?ilanlar=' + selectedIds.join(',');
                    
                    linkInput.value = collectionUrl;
                    generateLinkBtn.classList.add('hidden');
                    linkInput.classList.remove('hidden');
                    copyLinkBtn.classList.remove('hidden');
                });
            }

            if(copyLinkBtn) {
                copyLinkBtn.addEventListener('click', function() {
                    linkInput.select();
                    document.execCommand('copy');
                    
                    const originalText = copyLinkBtn.innerHTML;
                    copyLinkBtn.innerHTML = '✅ Kopyalandı!';
                    copyLinkBtn.classList.replace('bg-[#25D366]', 'bg-[#1d2a5b]');
                    
                    setTimeout(() => {
                        copyLinkBtn.innerHTML = originalText;
                        copyLinkBtn.classList.replace('bg-[#1d2a5b]', 'bg-[#25D366]');
                    }, 2000);
                });
            }
        });
    </script>
    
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