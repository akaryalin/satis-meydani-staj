<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İlanı Düzenle - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- AJAX Fotoğraf Silme İşlemi İçin Güvenlik Anahtarı (Zorunlu) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    {{-- ÜST BAR --}}
    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center justify-between px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
        <a href="{{ route('listings.my') }}" class="text-[#ffe838] text-sm hover:underline font-bold">← İlanlarıma Dön</a>
    </div>

    <div class="max-w-3xl mx-auto mt-10 bg-white border border-[#d8dfea] rounded p-8 shadow-sm">
        <h2 class="text-2xl font-bold text-[#1d2a5b] mb-6 border-b pb-3">İlanı Düzenle: <span class="text-gray-500">{{ $listing->title }}</span></h2>

        <form action="{{ route('listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">İlan Başlığı</label>
                <input type="text" name="title" value="{{ $listing->title }}" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999]">
            </div>

            <div class="mb-5 flex gap-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Fiyat (TL)</label>
                    <input type="number" name="price" value="{{ round($listing->price) }}" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999]">
                </div>
                <div class="w-1/2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Konum</label>
                    <input type="text" name="location" value="{{ $listing->location }}" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999]">
                </div>
            </div>

            {{-- DİNAMİK ÖZELLİKLER --}}
            @if($listing->details)
                @php $details = is_string($listing->details) ? json_decode($listing->details, true) : $listing->details; @endphp
                @if(is_array($details))
                    <div class="mb-5 bg-[#f7f9fc] border border-[#d8dfea] p-4 rounded">
                        <label class="block text-gray-700 text-sm font-bold mb-3 border-b pb-2">İlan Özellikleri</label>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($details as $key => $value)
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1 capitalize">{{ str_replace('_', ' ', $key) }}</label>
                                    <input type="text" name="details[{{ $key }}]" value="{{ $value }}" class="w-full border border-gray-300 p-2 rounded text-sm focus:outline-none focus:border-[#3B5999]">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">İlan Açıklaması</label>
                <textarea name="description" rows="6" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999]">{{ $listing->description }}</textarea>
            </div>

            {{-- FOTOĞRAF GALERİSİ VE YÖNETİMİ --}}
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2 border-b pb-2">Mevcut Fotoğraflar</label>
                
                <div class="flex flex-wrap gap-4 mb-4 p-4 border border-gray-200 bg-gray-50 rounded min-h-[120px]">
                    @if($listing->images && $listing->images->count() > 0)
                        @foreach($listing->images as $img)
                            <div class="relative w-24 h-24 border border-gray-300 bg-white rounded shadow-sm group" id="imageBox-{{ $img->id }}">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover rounded">
                                {{-- Kırmızı Silme Çarpısı (VS CODE HATASI BURADA TEK TIRNAKLA ÇÖZÜLDÜ) --}}
                                <button type="button" onclick="deleteImage('{{ $img->id }}')" class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-xs shadow-md hover:bg-red-700 hover:scale-110 transition opacity-0 group-hover:opacity-100" title="Fotoğrafı Sil">X</button>
                            </div>
                        @endforeach
                    @elseif($listing->image)
                        <div class="w-24 h-24 border border-gray-300 bg-white rounded shadow-sm">
                            <img src="{{ asset('storage/' . $listing->image) }}" class="w-full h-full object-cover rounded">
                        </div>
                    @else
                        <div class="w-full flex items-center justify-center text-sm text-gray-400 italic">Yüklü fotoğraf bulunmuyor.</div>
                    @endif
                </div>

                <div class="p-4 border-2 border-dashed border-[#d8dfea] rounded bg-white">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Yeni Fotoğraf Ekle (Çoklu Seçim Yapabilirsiniz)</label>
                    <input type="file" name="images[]" multiple accept="image/jpeg, image/png, image/jpg" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-[#eff2f7] file:text-[#3B5999] cursor-pointer hover:file:bg-[#e4e9f2]">
                </div>
            </div>

            <button type="submit" class="bg-[#42b72a] text-white font-bold py-4 px-8 rounded border border-[#368a23] hover:bg-[#369e23] w-full text-xl shadow transition">
                Değişiklikleri Kaydet
            </button>
        </form>
    </div>

    {{-- AJAX İLE SAYFA YENİLENMEDEN HIZLI FOTOĞRAF SİLME MOTORU --}}
    <script>
        function deleteImage(imageId) {
            // Soru sorma (confirm) kodu tamamen silindi. Direkt siliyor!
            fetch('/ilan-resmi-sil/' + imageId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    let box = document.getElementById('imageBox-' + imageId);
                    box.style.transform = 'scale(0)';
                    box.style.opacity = '0';
                    box.style.transition = '0.3s';
                    setTimeout(() => box.remove(), 300);
                } else {
                    alert('Hata: ' + (data.message || 'Yetkiniz yok.'));
                }
            })
            .catch(error => {
                console.error('Silme Hatası:', error);
                alert('Sistemsel bir hata oluştu!');
            });
        }
    </script>
</body>
</html>