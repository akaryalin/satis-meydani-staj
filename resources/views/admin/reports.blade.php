<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gelen Şikayetler - Admin Paneli</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex h-screen overflow-hidden">
    
    {{-- GERÇEK SATIŞ MEYDANI SOL MENÜSÜ --}}
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
            <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>
            
            <div class="bg-blue-900 rounded py-2">
                <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">İlan Yönetimi</span>
                <a href="{{ route('admin.listings.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">📦 Yayındaki İlanlar</a>
                <a href="{{ route('admin.listings.pending') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⏳ Onay Bekleyenler</a>
            </div>

            <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">👥 Kullanıcılar</a>
            
            <div class="bg-blue-900 rounded py-2 mt-2">
                <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">Bildirim Yönetimi</span>
                <a href="{{ route('admin.reports.index') }}" class="block py-1.5 px-4 text-sm bg-blue-800 font-bold text-white transition shadow-inner">⚠️ İhbar & Şikayetler</a>
                <a href="{{ route('admin.feedbacks.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">💡 Site İstek & Öneri</a>
                <a href="{{ route('admin.spam_logs') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-red-300 font-bold hover:text-white transition">🛑 Spam ve İhlaller</a>
            </div>
        </nav>

        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold text-white">🏠 Siteye Dön</a>
        </div>
    </div>

    {{-- SAĞ TARAF - ŞİKAYETLER TABLOSU --}}
    <div class="flex-1 flex flex-col overflow-y-auto">
        <header class="bg-white shadow-sm p-4 flex justify-between items-center border-b-4 border-red-500">
            <h2 class="text-xl font-bold text-red-600">⚠️ Kullanıcı & İlan Şikayetleri (İhbar Hattı)</h2>
        </header>

        <main class="p-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="p-4 font-bold text-gray-700 w-16">Tip</th>
                            <th class="p-4 font-bold text-gray-700">Şikayet Edilen (Hedef)</th>
                            <th class="p-4 font-bold text-gray-700">İhbar Eden</th>
                            <th class="p-4 font-bold text-gray-700">Şikayet Sebebi</th>
                            <th class="p-4 font-bold text-gray-700">Tarih</th>
                            <th class="p-4 font-bold text-gray-700 text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            <tr class="border-b border-gray-100 hover:bg-red-50 transition">
                                
                                {{-- 1. ŞİKAYET TİPİ (İlan mı Kullanıcı mı?) --}}
                                <td class="p-4 text-center">
                                    @if($report->reported_id)
                                        <span class="bg-purple-100 text-purple-700 p-1.5 rounded-lg text-lg" title="Kullanıcı Şikayeti">👤</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-700 p-1.5 rounded-lg text-lg" title="İlan Şikayeti">📦</span>
                                    @endif
                                </td>

                                {{-- 2. HEDEF (Kimi/Neyi Şikayet Etmiş?) --}}
                                <td class="p-4">
                                    @if($report->reported_id)
                                        <span class="font-bold text-purple-700">Kullanıcı: {{ $report->reported->name ?? 'Bilinmeyen' }}</span>
                                        <span class="block text-xs text-gray-500">Kullanıcı ID: #{{ $report->reported_id }}</span>
                                    @elseif($report->listing)
                                        <a href="{{ route('listings.show', $report->listing->id) }}" target="_blank" class="font-bold text-[#3b5998] hover:underline">{{ $report->listing->title }}</a>
                                        <span class="block text-xs text-gray-500">İlan No: {{ $report->listing->id + 100000 }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Hedef sistemden silinmiş</span>
                                    @endif
                                </td>

                                {{-- 3. İHBAR EDEN (Kim Şikayet Etti?) --}}
                                <td class="p-4">
                                    @php
                                        // Eski ilan sistemi user_id, yeni sohbet sistemi reporter_id kullanıyor
                                        $ihbarEden = $report->reporter ?? $report->user;
                                    @endphp
                                    <span class="font-medium text-gray-800">{{ $ihbarEden ? $ihbarEden->name : 'Ziyaretçi (Misafir)' }}</span>
                                </td>

                                {{-- 4. SEBEP --}}
                                <td class="p-4 text-sm text-gray-600 font-medium">
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs line-clamp-2" title="{{ $report->reason }}">
                                        {{ $report->reason ?? 'Sebep belirtilmemiş' }}
                                    </span>
                                </td>

                                {{-- 5. TARİH --}}
                                <td class="p-4 text-sm text-gray-500">
                                    {{ $report->created_at->format('d.m.Y H:i') }}
                                </td>

                                {{-- 6. İŞLEM BUTONU --}}
                                <td class="p-4 text-center">
                                    @if($report->listing_id && $report->listing)
                                        <a href="{{ route('listings.show', $report->listing->id) }}" target="_blank" class="bg-[#1d2a5b] text-white px-4 py-2 rounded text-xs font-bold hover:bg-blue-800 shadow-sm transition">İlanı İncele</a>
                                    @elseif($report->reported_id)
                                        <button onclick="alert('Kullanıcı inceleme ve banlama sistemi yakında eklenecek!')" class="bg-purple-600 text-white px-3 py-2 rounded text-xs font-bold hover:bg-purple-700 shadow-sm transition">Profili İncele</button>
                                    @endif
                                </td>
                                
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500 font-bold">
                                    🎉 Harika! Şu an bekleyen hiçbir şikayet yok.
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