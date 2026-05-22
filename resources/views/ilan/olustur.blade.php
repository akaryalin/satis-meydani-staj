<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Yeni İlan Oluştur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Hata Mesajlarını Göster --}}
                    @if ($errors->any())
                        <div class="mb-4 text-red-600 bg-red-100 border border-red-400 p-3 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM BAŞLANGICI --}}
                    <form action="{{ route('ilan.kaydet') }}" method="POST" enctype="multipart/form-data">
                        @csrf 

                        {{-- Başlık --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">İlan Başlığı:</label>
                            <input type="text" name="baslik" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Örn: iPhone 13 Pro Max" required>
                        </div>

                        {{-- Fiyat --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Fiyat (TL):</label>
                            <input type="number" step="0.01" name="fiyat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="0.00" required>
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                            <select name="kategori" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    <option value="">Kategori Seçiniz</option>

    {{-- EMLAK GRUBU --}}
    <optgroup label="Emlak">
        <option value="konut">Konut (Daire, Villa)</option>
        <option value="is-yeri">İş Yeri (Dükkan, Ofis)</option>
        <option value="arsa">Arsa & Tarla</option>
    </optgroup>

    {{-- VASITA GRUBU --}}
    <optgroup label="Vasıta">
        <option value="otomobil">Otomobil</option>
        <option value="motosiklet">Motosiklet</option>
        <option value="ticari">Ticari Araçlar</option>
    </optgroup>

    {{-- ELEKTRONİK GRUBU --}}
    <optgroup label="Elektronik">
        <option value="telefon">Cep Telefonu</option>
        <option value="bilgisayar">Bilgisayar & Tablet</option>
        <option value="tv">Televizyon & Ses Sistemleri</option>
    </optgroup>
    
    {{-- DİĞER --}}
    <optgroup label="İkinci El ve Sıfır Alışveriş">
        <option value="giyim">Giyim & Aksesuar</option>
        <option value="mobilya">Ev Dekorasyon & Mobilya</option>
        <option value="spor">Spor & Outdoor</option>
    </optgroup>
</select>
                        </div>

                        {{-- Açıklama --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Açıklama:</label>
                            <textarea name="aciklama" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Ürünün özelliklerini buraya yazın..." required></textarea>
                        </div>

                        {{-- Resim Yükleme --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Ürün Resmi:</label>
                            <input type="file" name="resim" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        {{-- TEK VE GERÇEK KAYDET BUTONU --}}
                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 font-bold">İptal</a>
                            
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition duration-150 ease-in-out">
                                İlanı Yayınla
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>