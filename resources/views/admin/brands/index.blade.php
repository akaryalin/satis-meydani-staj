<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marka & Model Yönetimi - SatışMeydanı Admin</title>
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

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-[#1d2a5b]">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">1. Yeni Marka Ekle</h3>
                    <form action="{{ route('admin.brands.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Marka Adı</label>
                            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500" placeholder="Örn: BMW, Apple" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hangi Kategoriye Ait?</label>
                            <select name="category_id" class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:border-blue-500" required>
                                <option value="" disabled selected>-- Kategori Seçin --</option>
                                @php
                                    $allCategories = \App\Models\Category::whereNull('parent_id')->with('subcategories')->get();
                                @endphp
                                @foreach($allCategories as $main)
                                    <optgroup label="{{ $main->icon }} {{ $main->name }}">
                                        <option value="{{ $main->id }}">Genel Kategori: {{ $main->name }}</option>
                                        @foreach($main->subcategories as $sub)
                                            <option value="{{ $sub->id }}">↳ Alt Kategori: {{ $sub->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-gray-500 mt-1">Not: "Vasıta" (Genel) seçerseniz, altındaki tüm kategorilerde (Otomobil, Kamyonet) bu marka görünür.</p>
                        </div>
                        <button type="submit" class="w-full bg-[#1d2a5b] hover:bg-blue-800 text-white font-bold py-2 px-4 rounded transition">Markayı Ekle</button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-blue-400">
                    <h3 class="font-bold text-lg border-b pb-2 mb-4">2. Markaya Model Ekle</h3>
                    <form action="{{ route('admin.brand_models.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hangi Markaya Eklenecek?</label>
                            <select name="brand_id" class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:border-blue-500" required>
                                <option value="" disabled selected>-- Önce Marka Seç --</option>
                                @foreach($brands as $brand)
                                    @php
                                        $cat = \Illuminate\Support\Facades\DB::table('categories')->where('id', $brand->category_id)->first();
                                    @endphp
                                    <option value="{{ $brand->id }}">{{ $brand->name }} ({{ $cat ? $cat->name : 'Tanımsız' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Model Adı</label>
                            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500" placeholder="Örn: 3.20i, iPhone 15" required>
                        </div>
                        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition">+ Alt Modeli Ekle</button>
                    </form>
                </div>

            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-t-4 border-t-red-500">
                <h3 class="font-bold text-lg border-b pb-2 mb-4">3. Mevcut Markalar ve Modeller</h3>
                
                @if(isset($brands) && $brands->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#1d2a5b] text-white text-sm uppercase">
                                    <th class="py-3 px-4 border-b">Marka / Model Hiyerarşisi</th>
                                    <th class="py-3 px-4 border-b text-center w-32">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($brands as $brand)
                                    <tr class="bg-gray-100 border-b border-gray-300">
                                        <td class="py-3 px-4 font-black text-lg text-gray-800">
                                            {{ $brand->name }} 
                                            @php
                                                $catInfo = \Illuminate\Support\Facades\DB::table('categories')->where('id', $brand->category_id)->first();
                                            @endphp
                                            <span class="text-xs text-blue-600 font-bold ml-2 bg-blue-100 px-2 py-1 rounded">({{ $catInfo ? $catInfo->name : 'Kategori Yok' }})</span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="inline-block m-0" onsubmit="return confirm('DİKKAT! Bu markayı ve ona bağlı TÜM MODELLERİ silmek istediğinize emin misiniz?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-3 rounded shadow-sm transition">🗑️ Markayı Sil</button>
                                            </form>
                                        </td>
                                    </tr>
                                    
                                    @php
                                        $models = \Illuminate\Support\Facades\DB::table('brand_models')->where('brand_id', $brand->id)->orderBy('name')->get();
                                    @endphp

                                    @foreach($models as $model)
                                        <tr class="hover:bg-gray-50 border-b border-gray-200">
                                            <td class="py-2 px-4 text-gray-600 pl-12 font-medium">
                                                ↳ {{ $model->name }}
                                            </td>
                                            <td class="py-2 px-4 text-center">
                                                <form action="{{ route('admin.models.destroy', $model->id) }}" method="POST" class="inline-block m-0" onsubmit="return confirm('Bu modeli silmek istediğinize emin misiniz?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-[10px] bg-red-400 hover:bg-red-600 text-white font-bold py-1 px-2 rounded shadow-sm transition">🗑️ Sil</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <span class="text-5xl block mb-3">🏷️</span>
                        <p class="font-bold text-gray-500">Henüz hiç marka eklenmemiş!</p>
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>
</body>
</html>