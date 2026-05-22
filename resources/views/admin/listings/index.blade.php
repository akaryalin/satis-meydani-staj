<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İlan Yönetimi - SatışMeydanı Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    {{-- TEK SATIRDA SİDEBAR ÇAĞRILDI --}}
    @include('layouts.admin-sidebar')

    <div class="flex-1 flex flex-col overflow-y-auto">
        <main class="p-6">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-yellow-500">
                <h3 class="font-bold text-xl border-b pb-2 mb-4">Sistemdeki Tüm İlanlar (Zabıta Kontrolü)</h3>
                
                @if(isset($listings) && $listings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-sm uppercase">
                                    <th class="py-3 px-4 border-b">İlan</th>
                                    <th class="py-3 px-4 border-b">Fiyat</th>
                                    <th class="py-3 px-4 border-b">Satıcı</th>
                                    <th class="py-3 px-4 border-b text-center">Durum</th>
                                    <th class="py-3 px-4 border-b text-center">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listings as $listing)
                                    <tr class="hover:bg-gray-50 border-b">
                                        <td class="py-3 px-4 text-gray-800 font-bold">
                                            #{{ $listing->id }} - {{ $listing->title ?? 'İlan Başlığı Yok' }}
                                        </td>
                                        <td class="py-3 px-4 text-green-600 font-bold">{{ number_format($listing->price ?? 0, 0, ',', '.') }} ₺</td>
                                        <td class="py-3 px-4 text-blue-600">{{ $listing->user->name ?? 'Bilinmeyen Satıcı' }}</td>
                                        
                                        <td class="py-3 px-4 text-center">
                                            @if($listing->status == 'pending')
                                                <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">⏳ Bekliyor</span>
                                            @elseif($listing->status == 'active')
                                                <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">✅ Yayında</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1 rounded">❌ Reddedildi</span>
                                            @endif
                                        </td>

                                        <td class="py-3 px-4 text-center">
                                            
                                            @if($listing->status == 'pending')
                                                <div class="flex flex-col gap-2 items-center justify-center">
                                                    
                                                    {{-- ONAYLA BUTONU --}}
                                                    <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" class="w-full max-w-[200px]">
                                                        @csrf
                                                        <button type="submit" class="w-full text-xs bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-2 rounded shadow-sm">
                                                            ✅ İlanı Onayla
                                                        </button>
                                                    </form>

                                                    {{-- REDDET KUTUSU VE BUTONU --}}
                                                    <form action="{{ route('admin.listings.reject', $listing->id) }}" method="POST" class="w-full max-w-[200px] flex flex-col gap-1 bg-red-50 border border-red-200 p-2 rounded">
                                                        @csrf
                                                        <input type="text" name="reason" placeholder="Ret sebebi yazın..." required class="text-xs border border-red-300 rounded px-2 py-1.5 w-full focus:outline-none focus:border-red-500 text-gray-800 font-semibold shadow-inner">
                                                        <button type="submit" class="w-full text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-2 rounded shadow-sm">
                                                            ❌ Reddet
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                {{-- Sil butonu --}}
                                                <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST" onsubmit="return confirm('Silmek istediğine emin misin?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-3 rounded shadow-sm">
                                                        🗑️ Kalıcı Sil
                                                    </button>
                                                </form>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10 text-gray-400">
                        <span class="text-6xl block mb-4">📦</span>
                        <p class="text-lg font-bold text-gray-500">Sistemde Henüz Hiç İlan Yok!</p>
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>

</body>
</html>