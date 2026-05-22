<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} Özellikleri - SatışMeydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    <div class="w-64 bg-[#1d2a5b] text-white flex flex-col">
        <div class="p-5 text-2xl font-black border-b border-blue-800 tracking-wider">
            Satış<span class="text-blue-400">Meydanı</span>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📊 Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 bg-blue-800 rounded transition font-bold text-white shadow-inner">📁 Kategoriler</a>
            <a href="{{ route('admin.brands.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">🏷️ Marka & Model</a>
            <a href="{{ route('admin.listings.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">📦 İlan Yönetimi</a>
            <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition text-gray-300 hover:text-white">👥 Kullanıcılar</a>
        </nav>
        <div class="p-4 border-t border-blue-800">
            <a href="/" class="block w-full py-2 px-4 text-center bg-red-500 rounded hover:bg-red-600 transition font-bold text-white shadow-sm">🏠 Siteye Dön</a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <main class="p-6">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-black text-gray-800 flex items-center gap-2">
                        <span class="text-3xl">{{ $category->icon }}</span> {{ $category->name }} <span class="text-lg font-normal text-gray-500">- Dinamik Özellikleri</span>
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Bu kategori seçildiğinde müşteriye hangi sorular sorulsun?</p>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition">
                    ← Kategorilere Dön
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-[#1d2a5b] lg:col-span-1 h-fit">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">Yeni Özellik (Soru) Ekle</h3>
                    
                    <form action="{{ route('admin.category_features.store', $category->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Özellik Adı <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none" placeholder="Örn: Kilometre, Vites Tipi, Metrekare" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Veri Tipi (Nasıl Sorulsun?) <span class="text-red-500">*</span></label>
                            <select name="type" id="typeSelector" class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:border-blue-500 focus:outline-none" required>
                                <option value="text">Düz Metin (Örn: Renk, Hasar Durumu)</option>
                                <option value="number">Sadece Sayı (Örn: Kilometre, Fiyat, Metrekare)</option>
                                <option value="select">Açılır Menü / Seçenek (Örn: Vites, Yakıt)</option>
                            </select>
                        </div>

                        <div class="mb-4 hidden bg-blue-50 p-3 rounded border border-blue-200" id="optionsBox">
                            <label class="block text-sm font-bold text-blue-800 mb-1">Seçenekler (Aralarına virgül koyun) <span class="text-red-500">*</span></label>
                            <textarea name="options" rows="3" class="w-full border border-blue-300 rounded px-3 py-2 focus:border-blue-500 focus:outline-none" placeholder="Örn: Manuel, Otomatik, Yarı Otomatik"></textarea>
                            <p class="text-xs text-blue-600 mt-1 font-bold">Sadece "Açılır Menü" tipinde geçerlidir.</p>
                        </div>

                        <button type="submit" class="w-full bg-[#1d2a5b] hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition">Özelliği Kaydet</button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-blue-400 lg:col-span-2">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">Bu Kategoriye Ait Sorular</h3>
                    
                    @if($category->features->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-600 text-sm uppercase">
                                        <th class="py-3 px-4 border-b">Soru Adı</th>
                                        <th class="py-3 px-4 border-b">Tipi</th>
                                        <th class="py-3 px-4 border-b">Seçenekler</th>
                                        <th class="py-3 px-4 border-b text-center">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->features as $feature)
                                        <tr class="hover:bg-gray-50 border-b">
                                            <td class="py-3 px-4 font-bold text-gray-800">{{ $feature->name }}</td>
                                            <td class="py-3 px-4">
                                                @if($feature->type == 'number') <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">123 Sayı</span>
                                                @elseif($feature->type == 'select') <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-bold">▼ Açılır Menü</span>
                                                @else <span class="bg-gray-200 text-gray-800 px-2 py-1 rounded text-xs font-bold">✎ Metin</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-sm text-gray-600">
                                                @if($feature->type == 'select' && $feature->options)
                                                    {{ implode(', ', $feature->options) }}
                                                @else
                                                    <span class="text-gray-400 italic">- Müşteri serbestçe yazacak -</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <form action="{{ route('admin.category_features.destroy', $feature->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bu özelliği silmek istediğinize emin misiniz?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded shadow-sm">🗑️ Sil</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-10 text-gray-400">
                            <span class="text-5xl block mb-3">⚙️</span>
                            <p class="font-bold text-gray-500">Bu kategoriye henüz özellik eklenmemiş!</p>
                            <p class="text-sm">Soldaki formdan "Kilometre, Vites Tipi" gibi sorular eklemeye başlayın.</p>
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    document.getElementById('typeSelector').addEventListener('change', function() {
        var optionsBox = document.getElementById('optionsBox');
        if (this.value === 'select') {
            optionsBox.classList.remove('hidden');
        } else {
            optionsBox.classList.add('hidden');
        }
    });
</script>

</body>
</html>