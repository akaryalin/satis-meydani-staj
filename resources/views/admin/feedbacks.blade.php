<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site İstek ve Önerileri - Admin Paneli</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex h-screen overflow-hidden">
    
    {{-- SOL MENÜ: DASHBOARD İLE TAM UYUMLU --}}
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
            <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>

            {{-- İLAN YÖNETİMİ GRUBU --}}
            <div class="bg-blue-900/50 rounded py-2 mt-2 border border-blue-800/50">
                <span class="block px-4 text-[10px] text-gray-400 uppercase font-bold mb-1 tracking-widest">İlan Yönetimi</span>
                <a href="{{ route('admin.listings.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">📦 Yayındaki İlanlar</a>
                <a href="{{ route('admin.listings.pending') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⏳ Onay Bekleyenler</a>
            </div>

            <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">👥 Kullanıcılar</a>
            
            {{-- BİLDİRİM YÖNETİMİ GRUBU --}}
            <div class="bg-blue-900/50 rounded py-2 mt-2 border border-blue-800/50">
                <span class="block px-4 text-[10px] text-gray-400 uppercase font-bold mb-1 tracking-widest">Bildirim Yönetimi</span>
                <a href="{{ route('admin.reports.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⚠️ İlan Şikayetleri</a>
                
                {{-- AKTİF SAYFA VURGUSU --}}
                <a href="{{ route('admin.feedbacks.index') }}" class="block py-1.5 px-4 text-sm bg-blue-800 rounded font-bold text-white shadow-inner transition">💡 Site İstek & Öneri</a>
                
                <a href="{{ route('admin.spam_logs') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-red-300 font-bold hover:text-white transition">🛑 Spam ve İhlaller</a>
            </div>
        </nav>
        
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold text-white">🏠 Siteye Dön</a>
        </div>
    </div>

    {{-- SAĞ TARAF: İÇERİK ALANI --}}
    <div class="flex-1 flex flex-col overflow-y-auto">
        <header class="bg-white shadow-sm p-4 flex justify-between items-center border-b-4 border-blue-500">
            <h2 class="text-xl font-bold text-blue-800">💡 Geri Bildirim Radarı</h2>
            <div class="flex gap-4 text-[11px] font-bold">
                <span class="flex items-center gap-1 text-red-600"><span class="w-3 h-3 bg-red-100 border border-red-300 rounded"></span> Şikayet</span>
                <span class="flex items-center gap-1 text-blue-600"><span class="w-3 h-3 bg-blue-100 border border-blue-300 rounded"></span> İstek/Öneri</span>
            </div>
        </header>

        <main class="p-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[13px]">
                            <th class="p-4 font-bold text-gray-600 w-20">Tür</th>
                            <th class="p-4 font-bold text-gray-600">Gönderen</th>
                            <th class="p-4 font-bold text-gray-600">Konu & Mesaj</th>
                            <th class="p-4 font-bold text-gray-600 w-32">Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedbacks as $feedback)
                            @php
                                $isComplaint = str_contains($feedback->subject, '[Şikayet]');
                                $rowClass = $isComplaint ? 'bg-red-50/50 hover:bg-red-100/70' : 'bg-blue-50/50 hover:bg-blue-100/70';
                                $badgeClass = $isComplaint ? 'bg-red-600' : 'bg-blue-600';
                            @endphp
                            <tr class="border-b border-gray-100 transition {{ $rowClass }}">
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded text-[9px] font-black text-white uppercase {{ $badgeClass }}">
                                        {{ $isComplaint ? 'Şikayet' : 'İstek' }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm">
                                    <div class="font-bold text-[#1d2a5b]">{{ $feedback->user ? $feedback->user->name : 'Ziyaretçi' }}</div>
                                    <div class="text-[10px] text-gray-400">ID: #{{ $feedback->id }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-gray-800 text-sm mb-1">
                                        {{ str_replace(['[Şikayet]', '[İstek / Öneri]'], '', $feedback->subject) }}
                                    </div>
                                    <div class="text-gray-600 text-xs leading-relaxed italic">
                                        "{{ $feedback->message }}"
                                    </div>
                                </td>
                                <td class="p-4 text-[11px] text-gray-500 font-medium">
                                    {{ $feedback->created_at->translatedFormat('d F Y') }}<br>
                                    {{ $feedback->created_at->format('H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center text-gray-400 font-bold">
                                    📩 Henüz bir geri bildirim alınmadı.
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