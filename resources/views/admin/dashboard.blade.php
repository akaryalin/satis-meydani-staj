<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SatışMeydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    {{-- TEK SATIRDA SİDEBAR ÇAĞRILDI --}}
    @include('layouts.admin-sidebar')

    <div class="flex-1 flex flex-col overflow-y-auto">
        
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-700">Sistem Özeti</h2>
            <div class="text-sm font-semibold text-gray-500">
                Giriş Yapan: <span class="text-[#1d2a5b]">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="p-6">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <a href="{{ route('admin.listings.index') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-blue-500 hover:bg-blue-50 transition cursor-pointer">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wide">Sistemdeki Toplam İlan</div>
                    <div class="text-3xl font-black text-gray-800 mt-2">{{ $totalListings ?? 0 }}</div>
                </a>

                <a href="{{ route('admin.users.index') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-green-500 hover:bg-green-50 transition cursor-pointer">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wide">Kayıtlı Kullanıcılar</div>
                    <div class="text-3xl font-black text-gray-800 mt-2">{{ $totalUsers ?? 0 }}</div>
                </a>

                @php
                    $bekleyenSayisi = \App\Models\Listing::where('status', 'pending')->count();
                @endphp
                <a href="{{ route('admin.listings.pending') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-yellow-500 hover:bg-yellow-50 transition cursor-pointer">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wide">Onay Bekleyen İlanlar</div>
                    <div class="text-3xl font-black text-gray-800 mt-2">{{ $bekleyenSayisi }}</div>
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden max-w-3xl">
                <div class="bg-[#1d2a5b] text-white px-6 py-4 flex items-center gap-2">
                    <span class="text-xl">📢</span>
                    <h3 class="font-bold text-lg">Tüm Kullanıcılara Duyuru Gönder</h3>
                </div>
                
                <form action="{{ route('admin.send.announcement') }}" method="POST" class="p-6">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Duyuru İkonu (Emoji)</label>
                        <select name="icon" class="w-24 p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 bg-white text-xl">
                            <option value="📢">📢</option>
                            <option value="🚀">🚀</option>
                            <option value="⚠️">⚠️</option>
                            <option value="🎁">🎁</option>
                            <option value="🎉">🎉</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Duyuru Başlığı</label>
                        <input type="text" name="title" placeholder="Örn: Sistem Bakımı Hakkında" required class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Duyuru İçeriği</label>
                        <textarea name="message" rows="3" placeholder="Tüm kullanıcılara gidecek mesajı buraya yazın..." required class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 resize-none"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow flex items-center gap-2 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" /></svg>
                            Şimdi Gönder
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>

</div>

</body>
</html>