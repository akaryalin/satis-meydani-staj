<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spam ve İhlaller - SatışMeydanı Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
            <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>

            <div class="bg-blue-900 rounded py-2 mt-2">
                <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">İlan Yönetimi</span>
                <a href="{{ route('admin.listings.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">📦 Yayındaki İlanlar</a>
                <a href="{{ route('admin.listings.pending') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⏳ Onay Bekleyenler</a>
            </div>

            <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">👥 Kullanıcılar</a>
            
            <div class="bg-blue-900 rounded py-2 mt-2">
                <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">Bildirim Yönetimi</span>
                <a href="{{ route('admin.reports.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⚠️ İlan Şikayetleri</a>
                <a href="{{ route('admin.feedbacks.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">💡 Site İstek & Öneri</a>
                <a href="{{ route('admin.spam_logs') }}" class="block py-1.5 px-4 text-sm bg-blue-800 rounded text-white font-bold transition">🛑 Spam ve İhlaller</a>
            </div>
        </nav>
        
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold">🏠 Siteye Dön</a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-y-auto">
        
        <header class="bg-white shadow-sm p-4 flex justify-between items-center sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-bold text-gray-700">Kural İhlali Kayıtları</h2>
                @if($unresolvedCount > 0)
                    <span class="bg-red-100 text-red-600 text-xs font-bold px-3 py-1 rounded-full border border-red-200 animate-pulse">
                        {{ $unresolvedCount }} Yeni İhlal
                    </span>
                @endif
            </div>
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

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Kullanıcı</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">İhlal Nedeni / Kaynak</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider w-1/2">Orijinal Metin (Sansürsüz)</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider text-right">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($logs as $log)
                            <tr class="hover:bg-gray-50 transition {{ $log->is_resolved ? 'opacity-50 bg-gray-50' : 'bg-white' }}">
                                <td class="px-6 py-4">
                                    @if($log->is_resolved)
                                        <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded text-xs font-bold"><i class="fas fa-check mr-1"></i> İncelendi</span>
                                    @else
                                        <span class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold shadow-sm"><i class="fas fa-exclamation-triangle mr-1"></i> Bekliyor</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#1d2a5b]">{{ $log->user->name ?? 'Ziyaretçi' }}</div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">{{ $log->created_at->format('d.m.Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold {{ str_contains($log->reason, 'Link') ? 'text-blue-600' : 'text-red-600' }}">
                                        {{ $log->reason }}
                                    </div>
                                    <div class="text-[10px] font-bold text-gray-500 bg-gray-200 inline-block px-2 py-0.5 rounded mt-1">
                                        Kaynak: {{ $log->model_type }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-normal min-w-[300px]">
                                    <div class="bg-gray-100 p-3 rounded text-xs text-gray-800 font-mono border border-gray-200 break-words">
                                        {!! nl2br(e($log->original_text)) !!}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if(!$log->is_resolved)
                                    <form action="{{ route('admin.resolve_spam', $log->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-[#1d2a5b] hover:bg-blue-900 text-white px-4 py-2 rounded text-xs font-bold transition shadow-sm">
                                            İncelendi İşaretle
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs font-bold text-gray-400"><i class="fas fa-check-double"></i> Kapatıldı</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="text-5xl mb-4">🛡️</div>
                                    <h3 class="text-gray-700 font-bold text-lg">Sistem Tertemiz!</h3>
                                    <p class="text-sm text-gray-500 mt-1">Şu ana kadar herhangi bir kural ihlali tespit edilmedi.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</div>

</body>
</html>