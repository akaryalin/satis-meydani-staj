<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⏳ Onay Bekleyen İlanlar - SatışMeydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
    <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
    <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
    <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>
    
    <div class="bg-blue-900 rounded py-2">
        <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">İlan Yönetimi</span>
        <a href="{{ route('admin.listings.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">📦 Yayındaki İlanlar</a>
        {{-- Onay bekleyenler aktif --}}
        <a href="{{ route('admin.listings.pending') }}" class="block py-1.5 px-4 text-sm bg-blue-800 font-bold text-white transition shadow-inner">⏳ Onay Bekleyenler</a>
    </div>

    <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">👥 Kullanıcılar</a>
    
    <div class="bg-blue-900 rounded py-2 mt-2">
        <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">Bildirim Yönetimi</span>
        <a href="{{ route('admin.reports.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⚠️ İlan Şikayetleri</a>
        <a href="{{ route('admin.feedbacks.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">💡 Site İstek & Öneri</a>
        <a href="{{ route('admin.spam_logs') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-red-300 font-bold hover:text-white transition">🛑 Spam ve İhlaller</a>
    </div>
</nav>
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold text-white shadow-sm">🏠 Siteye Dön</a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <main class="p-6">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-orange-500">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="font-bold text-xl text-gray-800">⏳ Gümrük: Onay Bekleyen İlanlar</h3>
                    <span class="bg-orange-100 text-orange-800 font-bold py-1 px-3 rounded-full text-sm">Bekleyen: {{ $listings->count() ?? 0 }}</span>
                </div>
                
                @if(isset($listings) && $listings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-sm uppercase">
                                    <th class="py-3 px-4 border-b">Tarih</th>
                                    <th class="py-3 px-4 border-b">İlan Başlığı</th>
                                    <th class="py-3 px-4 border-b">Fiyat</th>
                                    <th class="py-3 px-4 border-b">Satıcı</th>
                                    <th class="py-3 px-4 border-b text-center">İşlem Kararı</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listings as $listing)
                                    <tr class="hover:bg-gray-50 border-b">
                                        <td class="py-3 px-4 text-sm text-gray-500">{{ $listing->created_at->format('d.m.Y H:i') }}</td>
                                        <td class="py-3 px-4 font-bold text-gray-800">
                                            {{ $listing->title }}
                                            <a href="{{ route('listings.show', $listing->slug) }}" target="_blank" class="text-xs text-blue-500 ml-2 hover:underline">(👁️ İncele)</a>
                                        </td>
                                        <td class="py-3 px-4 text-orange-600 font-bold">{{ number_format($listing->price, 0, ',', '.') }} ₺</td>
                                        <td class="py-3 px-4 text-blue-600">{{ $listing->user->name ?? 'Bilinmiyor' }}</td>
                                        <td class="py-3 px-4 text-center">
                                            
                                            <div class="flex items-center justify-center gap-2">
                                                {{-- ONAYLA BUTONU --}}
                                                <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" class="m-0" onsubmit="return confirm('Bu ilanı onaylayıp vitrine çıkarmak istediğinize emin misiniz?');">
                                                    @csrf
                                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded text-xs font-bold shadow-sm transition">
                                                        ✅ Onayla
                                                    </button>
                                                </form>

                                                {{-- YAZI KUTULU REDDET BUTONU --}}
                                                <form action="{{ route('admin.listings.reject', $listing->id) }}" method="POST" class="m-0 flex items-center gap-1 bg-red-50 p-1 rounded border border-red-100">
                                                    @csrf
                                                    <input type="text" name="reason" placeholder="Ret sebebi yazın..." required class="border border-red-300 rounded px-2 py-1 text-xs w-40 focus:outline-none focus:border-red-500 text-gray-800 font-semibold shadow-inner">
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold shadow-sm transition">
                                                        ❌ Reddet
                                                    </button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10 text-gray-400">
                        <span class="text-6xl block mb-4">☕</span>
                        <p class="text-lg font-bold text-gray-500">Gümrük Tertemiz!</p>
                        <p class="text-sm">Şu an onay bekleyen hiçbir ilan yok patron. Kahveni yudumlayabilirsin.</p>
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>
<script>
    // VS Code'un kafası karışmasın diye tırnak içine alıp JavaScript sayısına (parseInt) çevirdik 👇
    let currentCount = parseInt("{{ isset($listings) ? $listings->count() : 0 }}") || 0;

    // Arka planda 5 saniyede bir (5000 milisaniye) çalışacak sessiz ajan
    setInterval(function() {
        // fetch içindeki rotayı da tırnak içinde yazdığımız için VS Code kızmaz
        fetch("{{ route('admin.listings.pending.count') }}")
            .then(response => response.json())
            .then(data => {
                // Eğer veritabanındaki sayı, bizim ekrandaki sayıdan BÜYÜKSE (Yeni ilan geldiyse)
                if (data.count > currentCount) {
                    // Sayfanın sağ üstünde şık bir uyarı göster
                    let toast = document.createElement('div');
                    toast.innerHTML = '🚨 Yeni bir ilan gümrüğe takıldı! Sayfa güncelleniyor...';
                    toast.className = 'fixed top-5 right-5 bg-blue-600 text-white font-bold px-6 py-3 rounded shadow-lg z-50 animate-bounce';
                    document.body.appendChild(toast);

                    // 1.5 saniye sonra sayfayı otomatik yenile ve yeni ilanı ekrana dök!
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } 
                // Eğer biz bir ilanı onayladıysak/sildiysek sayıyı eşitle
                else if (data.count < currentCount) {
                    currentCount = data.count;
                }
            })
            .catch(error => console.error('Radar hatası:', error));
    }, 5000); 
</script>

</body>
</html>