<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            İlanı Düzenle
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- GÜNCELLEME FORMU --}}
                    <form action="{{ route('ilan.guncelle', $ilan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf 
                        @method('PUT') {{-- Bu satır çok önemli! Güncelleme olduğunu belirtir --}}

                        {{-- Başlık --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">İlan Başlığı:</label>
                            <input type="text" name="baslik" value="{{ $ilan->baslik }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        {{-- Fiyat --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Fiyat (TL):</label>
                            <input type="number" step="0.01" name="fiyat" value="{{ $ilan->fiyat }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                            <select name="kategori" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="elektronik" {{ $ilan->kategori == 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                                <option value="vasita" {{ $ilan->kategori == 'vasita' ? 'selected' : '' }}>Vasıta</option>
                                <option value="ev-esyesi" {{ $ilan->kategori == 'ev-esyesi' ? 'selected' : '' }}>Ev Eşyası</option>
                            </select>
                        </div>

                        {{-- Açıklama --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Açıklama:</label>
                            <textarea name="aciklama" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>{{ $ilan->aciklama }}</textarea>
                        </div>

                        {{-- Resim (İsteğe Bağlı) --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Yeni Resim (Değiştirmek isterseniz):</label>
                            <input type="file" name="resim" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            @if($ilan->resim)
                                <p class="text-sm text-gray-500 mt-2">Şu anki resim:</p>
                                <img src="{{ asset('storage/' . $ilan->resim) }}" width="100" class="mt-1 rounded">
                            @endif
                        </div>

                        {{-- Butonlar --}}
                        <div class="flex items-center justify-end mt-4 gap-4">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:underline">İptal</a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Güncelle
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>