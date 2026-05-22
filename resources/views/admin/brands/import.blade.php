<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excel Yükle - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    
    {{-- SOL MENÜ --}}
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
            <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>
            
            <a href="{{ route('admin.excel.index') }}" class="block py-2.5 px-4 bg-blue-800 rounded transition font-bold text-white">📄 Excel Veri Yükle</a>
            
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
            </div>
        </nav>
        
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold">🏠 Siteye Dön</a>
        </div>
    </div>

    {{-- ANA İÇERİK ALANI --}}
    <div class="flex-1 flex flex-col overflow-y-auto">
        
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-700">Excel Veri Yükle</h2>
            <div class="text-sm font-semibold text-gray-500">
                Giriş Yapan: <span class="text-[#1d2a5b]">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="p-6">
            <div class="max-w-3xl mx-auto">
                @if (session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline font-bold">✅ {{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline font-bold">⚠️ {{ session('error') }}</span>
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-[#1d2a5b] text-white px-6 py-4 flex items-center gap-2">
                        <span class="text-xl">📄</span>
                        <h3 class="font-bold text-lg">Toplu Marka & Model Yükleme (Excel)</h3>
                    </div>
                    
                    <div class="p-6">
                        <p class="text-gray-500 mb-6 text-sm">
                            Orijinal TSB Excel (veya CSV) dosyasını değiştirmeden buradan yükleyebilirsiniz. Sistem; Motosiklet, Traktör ve Otomobilleri otomatik tanıyıp Vasıta altına dizecektir.
                        </p>

                        <form action="{{ url('/admin/excel-gercek-yukle') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Excel Dosyası Seçin</label>
                                <input type="file" name="excel_dosyasi" class="w-full p-2 border border-gray-300 rounded bg-gray-50 focus:outline-none focus:border-blue-500" required accept=".xlsx, .xls, .csv">
                            </div>
                            
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow flex justify-center items-center gap-2 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Verileri İçeri Aktar ve Çalıştır
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- 🚀 YÜKLEME EKRANI ANİMASYONU BURAYA GELDİ --}}
<div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex flex-col items-center justify-center text-white backdrop-blur-sm">
    <div class="animate-spin rounded-full h-20 w-20 border-t-4 border-b-4 border-blue-500 mb-4"></div>
    <h2 class="text-2xl font-bold mb-2">Devasa Veri Yükleniyor...</h2>
    <p class="text-gray-200 text-sm">Sonsuz derinlik mimarisi örülüyor, lütfen bekleyin.</p>
    <p class="text-xs text-red-400 mt-2 font-bold italic">Lütfen sekmeyi kapatmayın veya yenilemeyin!</p>
</div>

<script>
    // Form gönderildiğinde animasyonu gösteren JavaScript
    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('loadingOverlay').classList.remove('hidden');
    });
</script>

</body>
</html>