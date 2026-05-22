<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bildirimlerim - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    {{-- EVRENSEL ÜST BAR --}}
    @include('navbar')

    {{-- ANA SAYFAYA DÖN BUTONU --}}
    <div class="max-w-4xl mx-auto mt-6">
        <a href="/" class="inline-block bg-white border border-[#d8dfea] text-[#3B5999] text-sm font-bold px-4 py-2 rounded shadow-sm hover:bg-gray-50 transition">
            ← Ana Sayfaya Dön
        </a>
    </div>

    <div class="max-w-4xl mx-auto mt-4 bg-white border border-[#d8dfea] rounded shadow-sm p-6">
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h2 class="text-xl font-bold text-[#1d2a5b]">Bildirimlerim</h2>
            @php
                $aktifKullanici = \App\Models\User::find(Auth::id());
                $sayi = $aktifKullanici ? $aktifKullanici->unreadNotifications->count() : 0;
            @endphp
            <span class="text-sm font-bold text-gray-500">Okunmamış: <span class="text-red-500">{{ $sayi }}</span></span>
        </div>

        @if($notifications->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="text-5xl mb-3">📭</div>
                Şu an için hiç bildiriminiz bulunmuyor.
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach($notifications as $notification)
                    @php
                        // URL var mı diye kontrol ediyoruz
                        $hasUrl = isset($notification->data['url']) ? true : false;
                        $isRead = !is_null($notification->read_at);
                    @endphp

                    {{-- BİLDİRİM KARTI --}}
                    <div class="relative p-4 rounded border transition-all duration-300 group {{ $isRead ? 'bg-white border-gray-200 opacity-75' : 'bg-blue-50 border-blue-200 shadow-sm hover:shadow-md hover:-translate-y-0.5' }}">

                        {{-- 🚀 GİZLİ KAPSAYICI LİNK (Tünele gönderiyor) --}}
                        @if($hasUrl)
                            <a href="{{ route('notifications.readAndRedirect', $notification->id) }}" class="absolute inset-0 z-10 rounded cursor-pointer"></a>
                        @endif

                        <div class="relative flex items-center justify-between">
                            {{-- SOL KISIM: İkon ve Metin --}}
                            <div class="flex gap-4 items-center">
                                <div class="text-3xl">{{ $notification->data['icon'] ?? '🔔' }}</div>
                                <div>
                                    <h3 class="font-bold text-[#1d2a5b] transition {{ $isRead ? 'text-gray-600' : '' }} {{ $hasUrl ? 'group-hover:text-[#3b5998]' : '' }}">
                                        {{ $notification->data['title'] ?? 'Yeni Bildirim' }}
                                    </h3>
                                    <p class="text-sm text-gray-700 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                                    <div class="text-xs text-gray-400 mt-2 font-bold">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            {{-- SAĞ KISIM: Okundu İşaretle Formu (Sadece okundu yapmak isteyenler için) --}}
                            @if(!$isRead)
                                <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="relative z-20 ml-4">
                                    @csrf
                                    <button type="submit" class="text-xs bg-[#3B5999] text-white px-3 py-1.5 rounded font-bold hover:bg-[#29487d] transition cursor-pointer">
                                        Okundu İşaretle
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

</body>
</html>