<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onay Bekleyen İlanlar - SatışMeydanı Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    {{-- SOL MENÜ (AYNI TASARIM) --}}
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
            <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>
            
            {{-- AKTİF SAYFA --}}
            <a href="{{ route('admin.listings.pending') }}" class="block py-2.5 px-4 bg-blue-800 rounded transition font-bold text-white flex justify-between items-center">
                <span>⏳ Onay Bekleyenler</span>
                @if($pendingListings->count() > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingListings->count() }}</span>
                @endif
            </a>
        </nav>
        
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold">🏠 Siteye Dön</a>
        </div>
    </div>

    {{-- SAĞ İÇERİK ALANI --}}
    <div class="flex-1 flex flex-col overflow-y-auto">
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-700">Onay Bekleyen İlanlar</h2>
            <div class="text-sm font-semibold text-gray-500">
                Giriş Yapan: <span class="text-[#1d2a5b]">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="p-6">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                    <span class="block sm:inline font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold">İlan Görseli</th>
                            <th class="p-4 font-bold">Başlık / Fiyat</th>
                            <th class="p-4 font-bold">Kullanıcı</th>
                            <th class="p-4 font-bold">Tarih</th>
                            <th class="p-4 font-bold text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pendingListings as $listing)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4">
                                    <div class="w-16 h-16 bg-gray-200 rounded overflow-hidden flex items-center justify-center">
                                        @if($listing->image)
                                            <img src="{{ asset('storage/' . $listing->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs text-gray-400">Görsel Yok</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4">
                                    <a href="{{ route('listings.show', $listing->slug ?? $listing->id) }}" target="_blank" class="font-bold text-[#1d2a5b] hover:underline block mb-1">
                                        {{ $listing->title }}
                                    </a>
                                    <span class="text-green-600 font-bold text-sm">{{ number_format($listing->price, 0, ',', '.') }} TL</span>
                                </td>
                                <td class="p-4">
                                    <div class="text-sm font-semibold text-gray-800">{{ $listing->user->name ?? 'Bilinmiyor' }}</div>
                                    <div class="text-xs text-gray-500">{{ $listing->user->email ?? '' }}</div>
                                </td>
                                <td class="p-4 text-sm text-gray-500">
                                    {{ $listing->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-col gap-2 items-end">
                                        {{-- ONAYLA BUTONU --}}
                                        <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-1.5 px-4 rounded transition w-full sm:w-auto text-center">
                                                ✅ Onayla
                                            </button>
                                        </form>

                                        {{-- REDDET FORMU VE BUTONU --}}
                                        <form action="{{ route('admin.listings.reject', $listing->id) }}" method="POST" class="m-0 flex items-center gap-2">
                                            @csrf
                                            <input type="text" name="reason" placeholder="Ret Sebebi (Zorunlu değil)" class="border border-gray-300 rounded px-2 py-1 text-xs w-32 focus:outline-none focus:border-red-500">
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-1.5 px-4 rounded transition">
                                                ❌ Reddet
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    <div class="text-4xl mb-3">☕</div>
                                    <p class="font-bold text-lg text-gray-700">Şu an her yer tertemiz!</p>
                                    <p class="text-sm mt-1">Onay bekleyen hiçbir ilan bulunmuyor.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</div>

</body>
</html>