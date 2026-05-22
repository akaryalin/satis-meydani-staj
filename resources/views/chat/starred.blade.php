<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Yıldızlı Mesajlar - Satış Meydanı</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .noti-scroll::-webkit-scrollbar { width: 6px; }
        .noti-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .noti-scroll::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .noti-scroll::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        .btn-post-ad { background-color: #ffe838; color: #000; font-weight: bold; font-size: 12px; padding: 0 15px; height: 30px; line-height: 30px; text-decoration: none; display: inline-block; border: 1px solid #dcb808; border-radius: 3px; text-transform: uppercase; margin-right: 15px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-[#f0f2f5] font-sans antialiased text-gray-900">

    <!-- ÜST MENÜ (HEADER) BAŞLANGIÇ -->
    <div style="background-color: #3B5999;" class="h-[82px] w-full border-b border-[#29487d] min-w-[980px]">
        <div class="w-[980px] mx-auto h-full flex justify-between items-end pb-3">
            <a href="/" class="text-white hover:no-underline font-black text-[35px] tracking-tighter leading-none mb-1">satışmeydanı</a>
            <div class="flex items-center pb-1">
                <a href="{{ route('listings.create') }}" class="btn-post-ad">ÜCRETSİZ İLAN VER</a> 
                <a href="{{ route('chat.index') }}" class="text-white text-sm font-bold ml-4">Mesajlara Dön</a>
            </div>
        </div>
    </div>
    <!-- ÜST MENÜ BİTİŞ -->

    <div class="w-[980px] mx-auto mt-6 mb-12">
        <div class="bg-white border border-gray-300 shadow-sm flex rounded-md h-[600px] overflow-hidden">
            
            <!-- SOL MENÜ (AYNI KALIYOR) -->
            <div class="w-[300px] bg-[#f5f6f7] border-r border-gray-300 flex flex-col flex-shrink-0">
                <div class="h-14 flex items-center justify-between px-4 border-b border-gray-200 bg-[#f5f6f7]">
                    <h2 class="text-[15px] font-bold text-[#1d2a5b]">Mesajlarım</h2>
                    <a href="{{ route('chat.starred') }}" class="text-[12px] text-[#ff8f00] font-black flex items-center gap-1 transition">
                        <svg class="w-3.5 h-3.5" fill="#ff8f00" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        Yıldızlı
                    </a>
                </div>

                <div class="flex-1 overflow-y-auto noti-scroll">
                    @if(isset($conversations) && $conversations->count() > 0)
                        @foreach($conversations as $conv)
                            @php
                                $karsiTaraf = $conv->sender_id === Auth::id() ? $conv->receiver : $conv->sender;
                                $sonMesaj = $conv->messages->last();
                            @endphp
                            <a href="{{ route('chat.show', $conv->id) }}" class="flex items-center p-3 border-b border-gray-200 cursor-pointer hover:bg-gray-50 transition border-l-[3px] border-l-transparent">
                                <div class="w-10 h-10 rounded-full bg-[#f0f2f5] text-gray-600 flex items-center justify-center font-bold border border-gray-200 uppercase">
                                    {{ mb_substr($karsiTaraf->name, 0, 2) }}
                                </div>
                                <div class="ml-3 flex-1 overflow-hidden">
                                    <div class="flex justify-between items-center">
                                        <h3 class="font-bold text-[13px] text-gray-700 truncate">{{ $karsiTaraf->name }}</h3>
                                        <span class="text-[10px] text-gray-400">{{ $sonMesaj ? $sonMesaj->created_at->format('H:i') : '' }}</span>
                                    </div>
                                    <p class="text-[12px] text-gray-500 truncate mt-0.5 font-medium">
                                        {{ $sonMesaj ? ($sonMesaj->is_deleted ? '🗑️ Bu mesaj silindi.' : $sonMesaj->body) : 'Henüz mesaj yok' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="p-5 text-center text-gray-500 text-sm">Hiç mesajınız yok.</div>
                    @endif
                </div>
            </div>

            <!-- SAĞ TARAF: YILDIZLI MESAJLAR ALANI -->
            <div class="flex-1 bg-[#fcfcfc] flex flex-col relative overflow-hidden">
                <div class="h-14 px-5 border-b border-[#ffe082] flex items-center bg-[#fff8e1] flex-shrink-0">
                    <h2 class="font-bold text-[15px] text-[#ff8f00] flex items-center gap-2">
                        <svg class="w-5 h-5" fill="#ff8f00" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        Yıldızladığınız Önemli Mesajlar
                    </h2>
                </div>

                <div class="flex-1 overflow-y-auto p-5 noti-scroll">
                    @if(isset($starredMessages) && $starredMessages->count() > 0)
                        <div class="grid grid-cols-1 gap-4">
                            @foreach($starredMessages as $msg)
                                <div id="starred-card-{{ $msg->id }}" class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow transition overflow-hidden">
                                    <!-- Üst Kısım: İlan ve Sohbet Bilgisi -->
                                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-2 flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            @if($msg->conversation && $msg->conversation->listing)
                                                <img src="{{ asset('storage/' . ($msg->conversation->listing->image ?? 'default.png')) }}" class="w-6 h-6 object-cover rounded border border-gray-300" alt="Urun">
                                                <span class="text-[12px] font-bold text-[#1d2a5b] truncate max-w-[250px]">{{ $msg->conversation->listing->title }}</span>
                                            @else
                                                <span class="text-[12px] font-bold text-gray-500">Silinmiş İlan</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('chat.show', $msg->conversation_id) }}" class="text-[10px] font-bold text-[#3B5999] hover:underline bg-blue-50 px-2 py-1 rounded border border-blue-100 transition">Sohbete Git ↗</a>
                                    </div>
                                    
                                    <!-- Alt Kısım: Mesajın Kendisi -->
                                    <div class="p-4 flex gap-3 group">
                                        <div class="w-8 h-8 rounded-full bg-[#e0f2f1] text-[#3B5999] flex items-center justify-center font-bold text-[12px] border border-gray-200 uppercase flex-shrink-0">
                                            {{ mb_substr($msg->user->name, 0, 2) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[13px] font-bold text-gray-800">{{ $msg->user->id === Auth::id() ? 'Siz' : $msg->user->name }}</span>
                                                <span class="text-[10px] text-gray-400">{{ $msg->created_at->format('d M Y, H:i') }}</span>
                                            </div>
                                            
                                            <p class="text-[13px] text-gray-700 mt-1 leading-relaxed bg-[#f8f9fa] p-3 rounded-r-lg rounded-bl-lg border border-gray-100">
                                                {{ $msg->is_deleted ? '🚫 Bu mesaj silindi.' : $msg->body }}
                                            </p>
                                            
                                            <!-- 🚀 YENİ: KELİMELERİN ÜSTÜNE ÇIKMAYAN ŞIK BUTON -->
                                            <div class="mt-2 flex justify-end opacity-0 group-hover:opacity-100 transition">
                                                <button onclick="removeStar('{{ $msg->id }}')" class="bg-red-50 border border-red-200 text-[10px] font-bold text-red-600 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-full transition shadow-sm flex items-center gap-1">
                                                    ✖ Yıldızı Kaldır
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-center">
                            <svg class="w-20 h-20 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <h3 class="text-gray-500 font-bold text-[14px]">Henüz yıldızlanmış bir mesajınız yok.</h3>
                            <p class="text-gray-400 text-[12px] mt-1 max-w-xs">Adres, IBAN veya fiyat gibi önemli mesajları kaybetmemek için sohbet ekranındaki "⭐" ikonuna tıklayın.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function removeStar(msgId) {
            if(confirm('Bu mesajı yıldızlılardan çıkarmak istediğinize emin misiniz?')) {
                fetch(`/chat/message/${msgId}/star`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                }).then(res => res.json()).then(data => {
                    if(data.success && data.status === 'unstarred') {
                        let card = document.getElementById('starred-card-' + msgId);
                        if(card) {
                            card.style.opacity = '0';
                            setTimeout(() => { card.remove(); }, 300);
                        }
                    }
                }).catch(err => alert("Bir hata oluştu. Lütfen tekrar deneyin."));
            }
        }
    </script>
</body>
</html>