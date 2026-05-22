<div class="w-64 bg-[#1d2a5b] text-white flex flex-col shrink-0">
    <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
        Satış<span class="text-blue-400">Meydanı</span>
        <span class="block text-xs font-normal text-blue-300 mt-1">Yönetim Paneli</span>
    </div>
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <a href="/admin/dashboard" class="block py-2.5 px-4 rounded {{ request()->is('admin/dashboard') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-800 transition text-gray-300 hover:text-white' }}">📊 Dashboard</a>
        
        {{-- FİNANS SEKMESİ BURAYA EKLENDİ --}}
        <a href="{{ route('admin.finance') }}" class="block py-2.5 px-4 rounded {{ request()->routeIs('admin.finance') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-800 transition text-gray-300 hover:text-white' }}">📈 Finans & Raporlar</a>

        <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded {{ request()->routeIs('admin.categories.*') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-800 transition text-gray-300 hover:text-white' }}">📁 Kategoriler</a>
        <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded {{ request()->routeIs('admin.brands.*') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-800 transition text-gray-300 hover:text-white' }}">🏷️ Marka & Model</a>
        
        <div class="bg-blue-900 rounded py-2">
            <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">İlan Yönetimi</span>
            <a href="{{ route('admin.listings.index') }}" class="block py-1.5 px-4 text-sm rounded {{ request()->routeIs('admin.listings.index') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-700 text-gray-300 hover:text-white' }} transition">📦 Yayındaki İlanlar</a>
            <a href="{{ route('admin.listings.pending') }}" class="block py-1.5 px-4 text-sm rounded {{ request()->routeIs('admin.listings.pending') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-700 text-gray-300 hover:text-white' }} transition">⏳ Onay Bekleyenler</a>
        </div>

        <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded {{ request()->routeIs('admin.users.*') ? 'bg-blue-800 font-bold text-white' : 'hover:bg-blue-800 transition text-gray-300 hover:text-white' }}">👥 Kullanıcılar</a>
        
        <div class="bg-blue-900 rounded py-2 mt-2">
            <span class="block px-4 text-xs text-gray-400 uppercase font-bold mb-1">Bildirim Yönetimi</span>
            <a href="{{ route('admin.reports.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">⚠️ İlan Şikayetleri</a>
            <a href="{{ route('admin.feedbacks.index') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-gray-300 hover:text-white transition">💡 Site İstek & Öneri</a>
            <a href="{{ route('admin.spam_logs') }}" class="block py-1.5 px-4 text-sm rounded hover:bg-blue-700 text-red-300 font-bold hover:text-white transition">🛑 Spam ve İhlaller</a>
        </div>
    </nav>
    <div class="p-4 border-t border-blue-800">
        <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold text-white shadow-sm">
            🏠 Siteye Dön
        </a>
    </div>
</div>
@include('layouts.toast')