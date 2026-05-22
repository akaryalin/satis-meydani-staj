<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Yönetim Paneli') }}
            </h2>
            {{-- ÜSTTEKİ YEŞİL EKLEME BUTONU --}}
            <a href="{{ route('ilan.olustur') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                + Yeni İlan Ver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Başarı Mesajı (Yeşil Kutu) --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Yayındaki İlanlarım</h3>

                    @if($ilanlar->isEmpty())
                        {{-- HİÇ İLAN YOKSA BU GÖRÜNÜR --}}
                        <div class="text-center py-10">
                            <p class="text-gray-500 mb-4">Henüz hiç ilan vermediniz.</p>
                            <a href="{{ route('ilan.olustur') }}" class="text-blue-600 underline">İlk ilanını şimdi oluştur!</a>
                        </div>
                    @else
                        {{-- İLAN VARSA TABLO GÖRÜNÜR --}}
                        <table class="min-w-full border-collapse border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left w-20">Resim</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Başlık</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Fiyat</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center w-40">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ilanlar as $ilan)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if($ilan->resim)
                                                <img src="{{ asset('storage/' . $ilan->resim) }}" class="h-10 w-10 object-cover rounded">
                                            @else
                                                <span class="text-xs text-gray-400">Yok</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2 font-medium">{{ $ilan->baslik }}</td>
                                        <td class="border border-gray-300 px-4 py-2 text-green-600 font-bold">{{ number_format($ilan->fiyat, 2) }} TL</td>
                                        <td class="border border-gray-300 px-4 py-2 text-center">
                                            <div class="flex justify-center space-x-2">
                                                {{-- Düzenle --}}
                                                <a href="{{ route('ilan.duzenle', $ilan->id) }}" class="text-blue-500 hover:text-blue-700 font-bold">Düzenle</a>
                                                
                                                <span class="text-gray-300">|</span>
                                                
                                                {{-- Sil --}}
                                                <form action="{{ route('ilan.sil', $ilan->id) }}" method="POST" onsubmit="return confirm('Bu ilanı silmek istediğinize emin misiniz?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold">Sil</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>