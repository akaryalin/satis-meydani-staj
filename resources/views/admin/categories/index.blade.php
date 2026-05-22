<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Yönetimi - SatışMeydanı Admin</title>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-[#1d2a5b] lg:col-span-1 h-fit">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">Yeni Kategori Ekle</h3>
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Adı</label>
                            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Örn: Vasıta, Otomobil" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Üst Kategori (Opsiyonel)</label>
                            <select name="parent_id" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                <option value="">-- Ana Kategori Olsun (Bağımsız) --</option>
                                @foreach($mainCategories as $main)
                                    <option value="{{ $main->id }}">{{ $main->icon }} {{ $main->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Eğer bu bir alt kategoriyse (örn: Otomobil), ait olduğu ana kategoriyi (örn: Vasıta) seçin.</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">İkon (Sadece Ana Kategoriler İçin)</label>
                            <input type="text" name="icon" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Örn: 🚗, 🏠">
                        </div>
                        <button type="submit" class="w-full bg-[#1d2a5b] hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition">Kategoriyi Ekle</button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-blue-400 lg:col-span-2">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">Mevcut Kategoriler ve Alt Kategorileri</h3>
                    
                    @if(isset($categories) && $categories->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#1d2a5b] text-white text-sm uppercase">
                                        <th class="py-3 px-4 border-b">Kategori Ağacı</th>
                                        <th class="py-3 px-4 border-b text-center w-48">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $category)
                                        <tr class="bg-gray-100 border-b border-gray-300">
                                            <td class="py-3 px-4 font-black text-lg text-gray-800">
                                                {{ $category->icon }} {{ $category->name }}
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <a href="{{ route('admin.category_features.index', $category->id) }}" class="text-xs bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 px-3 rounded shadow-sm transition">⚙️ Özellikler</a>
                                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="m-0" onsubmit="return confirm('Silmek istediğine emin misin?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-3 rounded shadow-sm transition">🗑️ Sil</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        @foreach($category->subcategories as $sub)
                                            <tr class="hover:bg-gray-50 border-b border-gray-200">
                                                <td class="py-2 px-4 text-gray-600 pl-12">
                                                    ↳ {{ $sub->name }} <span class="text-xs text-gray-400 italic">({{ $sub->slug }})</span>
                                                </td>
                                                <td class="py-2 px-4 text-center">
                                                    <div class="flex items-center justify-center space-x-2">
                                                        <a href="{{ route('admin.category_features.index', $sub->id) }}" class="text-[10px] bg-blue-400 hover:bg-blue-600 text-white font-bold py-1 px-2 rounded shadow-sm transition">⚙️ Özellikler</a>
                                                        <form action="{{ route('admin.categories.destroy', $sub->id) }}" method="POST" class="m-0" onsubmit="return confirm('Silmek istediğine emin misin?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="text-[10px] bg-red-400 hover:bg-red-600 text-white font-bold py-1 px-2 rounded shadow-sm transition">🗑️ Sil</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <span class="text-5xl block mb-3">📁</span>
                            <p class="font-bold text-gray-500">Sistemde Henüz Hiç Kategori Yok!</p>
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
</div>

</body>
</html>