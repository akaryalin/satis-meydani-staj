<style>
    /* SENİN ÖZENLE SEÇTİĞİN HEADER BUTONLARI VE RENKLERİ */
    .fb-input { height: 23px; padding: 2px 3px; border: 1px solid #1d2a5b; font-size: 11px; width: 150px; margin: 0; box-sizing: border-box; }
    .fb-btn { height: 23px; background-color: #4267b2; border: 1px solid #29487d; color: white; font-size: 11px; font-weight: bold; padding: 0 10px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 20px; }
    .fb-btn:hover { background-color: #365899; }
    .fb-btn-green { height: 23px; background-color: #42b72a; border: 1px solid #368a23; color: white; font-size: 11px; font-weight: bold; padding: 0 6px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 21px; text-decoration: none; display: inline-block; width: 100%; text-align: center; }
    .fb-btn-green:hover { background-color: #369e23; }
    
    /* GOOGLE BUTONU */
    .fb-btn-google { height: 23px; background-color: #dd4b39; border: 1px solid #c53727; color: white; font-size: 11px; font-weight: bold; padding: 0 10px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 21px; text-decoration: none; display: inline-block; text-align: center; }
    .fb-btn-google:hover { background-color: #c53727; color: white; text-decoration: none;}

    .fb-label { color: white; font-size: 12px; font-weight: normal; cursor: pointer; display: block; margin-bottom: 2px; line-height: 12px; }

    /* SARI İLAN VER BUTONU */
    .btn-post-ad { background-color: #ffe838; color: #000; font-weight: bold; font-size: 12px; padding: 0 15px; height: 30px; line-height: 30px; text-decoration: none; display: inline-block; border: 1px solid #dcb808; border-radius: 3px; text-transform: uppercase; margin-right: 15px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    .btn-post-ad:hover { background-color: #ffd600; text-decoration: none; color: #000; }
    
    /* BİLDİRİM SCROLL BAR */
    .noti-scroll::-webkit-scrollbar { width: 6px; }
    .noti-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
    .noti-scroll::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
    .noti-scroll::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
</style>

<div style="background-color: #3B5999;" class="h-[82px] w-full border-b border-[#29487d] min-w-[980px]">
    <div class="w-[980px] mx-auto h-full flex justify-between items-end pb-3">
        <a href="/" class="text-white hover:no-underline font-black text-[35px] tracking-tighter leading-none mb-1">satışmeydanı</a>
        
        <div class="flex items-center pb-1">
            <a href="{{ route('listings.create') }}" class="btn-post-ad">ÜCRETSİZ İLAN VER</a>

            @guest
                <form method="POST" action="{{ route('login') }}" class="flex items-end m-0">
                    @csrf
                    <table cellspacing="0" cellpadding="0" style="border-collapse: separate; border-spacing: 0;">
                        <tbody>
                            <tr>
                                <td class="pl-0 pb-0"><label class="fb-label">E-posta</label></td>
                                <td class="pl-3 pb-0"><label class="fb-label">Şifre</label></td>
                                <td></td><td></td>
                            </tr>
                            <tr>
                                <td><input type="email" name="email" class="fb-input" required></td>
                                <td class="pl-3"><input type="password" name="password" class="fb-input" required></td>
                                <td class="pl-3"><button type="submit" class="fb-btn">Giriş Yap</button></td>
                                <td class="pl-3"><a href="{{ url('auth/google') }}" class="fb-btn-google">Google ile Giriş</a></td>
                            </tr>
                            <tr>
                                <td class="pt-1">
                                    <div class="flex items-center">
                                        <input type="checkbox" name="remember" id="remember" class="w-3 h-3 m-0">
                                        <label for="remember" class="text-[11px] text-white ml-1 cursor-pointer hover:underline">Beni hatırla</label>
                                    </div>
                                </td>
                                <td class="pl-3 pt-1"><a href="{{ route('password.request') }}" class="text-[11px] text-[#9cb4d8] hover:underline">Şifreni mi unuttun?</a></td>
                                <td class="pl-3 pt-1"><a href="{{ route('register') }}" class="fb-btn-green w-full">Kayıt Ol</a></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            @endguest

            @auth
                @php
                    $aktifKullanici = \App\Models\User::find(Auth::id());
                    $okunmamisSayisi = $aktifKullanici ? $aktifKullanici->unreadNotifications->count() : 0;
                    $sonBildirimler = $aktifKullanici ? $aktifKullanici->notifications()->take(5)->get() : collect();
                    
                    // 🚀 KESİN ÇÖZÜM: receiver_id yerine sohbet odası üzerinden güvenli arama yapıyoruz!
                    $toplamOkunmamisMesaj = \App\Models\Message::where('is_read', false)
                        ->where('user_id', '!=', Auth::id())
                        ->whereHas('conversation', function($query) {
                            $query->where('sender_id', Auth::id())
                                  ->orWhere('receiver_id', Auth::id());
                        })->count();
                @endphp
                
                @if(auth()->user()->is_admin == 1)
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-[11px] font-bold px-3 py-1.5 rounded border border-red-800 transition shadow-sm ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1.5a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1.5zM3 4.5A1.5 1.5 0 0 1 4.5 3h7A1.5 1.5 0 0 1 13 4.5v2.384l-1.816-1.556a.5.5 0 0 0-.648.047L8 7.5l-2.536-2.125a.5.5 0 0 0-.648-.047L3 6.884V4.5zM2 8.309l3.436-2.946L8 7.5l2.564-2.137L14 8.308V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V8.309z"/></svg> Admin Paneli
                    </a>
                @endif

                {{-- BİLDİRİM ÇANI VE AÇILIR MENÜSÜ --}}
                <div class="relative group z-50 flex items-center h-[40px] ml-4 mr-4 cursor-pointer">
                    <a href="{{ route('notifications.index') }}" class="relative text-white hover:text-[#ffe838] transition flex items-center h-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($okunmamisSayisi > 0)
                            <span class="absolute top-1.5 -right-2 bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full border border-[#3B5999]">
                                {{ $okunmamisSayisi }}
                            </span>
                        @endif
                    </a>
                    
                    {{-- AÇILIR BİLDİRİM KUTUSU --}}
                    <div class="absolute right-0 top-full pt-1 w-72 hidden group-hover:block cursor-default">
                        <div class="bg-white border border-gray-300 shadow-xl rounded-md overflow-hidden">
                            <div class="bg-[#f7f9fc] px-4 py-2 border-b border-gray-200 flex justify-between items-center">
                                <span class="font-bold text-[#1d2a5b] text-sm">Bildirimler</span>
                                <a href="{{ route('notifications.index') }}" class="text-[10px] text-blue-600 hover:underline">Tümünü Gör</a>
                            </div>
                            
                            <div class="max-h-64 overflow-y-auto noti-scroll bg-white">
                                @if($sonBildirimler->isEmpty())
                                    <div class="p-4 text-center text-xs text-gray-500">Hiç bildiriminiz yok.</div>
                                @else
                                    @foreach($sonBildirimler as $noti)
                                        <div class="p-3 border-b border-gray-100 hover:bg-gray-50 flex gap-3 {{ is_null($noti->read_at) ? 'bg-blue-50/50' : '' }}">
                                            <div class="text-xl mt-0.5">{{ $noti->data['icon'] ?? '🔔' }}</div>
                                            <div class="flex-1">
                                                <div class="text-xs font-bold text-[#1d2a5b] {{ is_null($noti->read_at) ? '' : 'text-gray-500' }}">{{ $noti->data['title'] ?? 'Duyuru' }}</div>
                                                <div class="text-[11px] text-gray-600 mt-0.5 line-clamp-2 leading-tight">{{ $noti->data['message'] ?? '' }}</div>
                                                <div class="text-[9px] text-gray-400 mt-1 font-semibold">{{ $noti->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            
                            @if($okunmamisSayisi > 0)
                                <form action="{{ route('notifications.markAsRead', 'all') }}" method="POST" class="m-0 border-t border-gray-200">
                                    @csrf
                                    <a href="{{ route('notifications.read.all') }}" class="block text-center text-xs text-blue-600 hover:underline mt-2 pb-2">
    Tümünü Okundu İşaretle
</a>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- MESAJLAR BUTONU (RADAR HEDEFİ EKLENDİ) --}}
                <div class="relative flex items-center h-[40px] mr-4" id="radar-mesaj-hedefi">
                    <a href="{{ route('chat.index') }}" class="relative text-white hover:text-[#ffe838] transition flex items-center h-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        
                        <span id="radar-mesaj-sayaci" class="{{ $toplamOkunmamisMesaj > 0 ? '' : 'hidden' }} absolute top-1.5 -right-2 bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full border border-[#3B5999]">
                            {{ $toplamOkunmamisMesaj }}
                        </span>
                    </a>
                </div>

                {{-- PROFİL MENÜSÜ --}}
                <div class="relative group z-50 flex items-center h-[40px]">
                    <button class="flex items-center text-white text-xs font-bold focus:outline-none h-full hover:text-[#ffe838] transition">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=E0F2F1&color=3B5999&size=32" class="w-6 h-6 border mr-2 bg-white">
                        <span>{{ Auth::user()->name }} ▼</span>
                    </button>
                    
                    <div class="absolute right-0 top-full pt-1 w-48 hidden group-hover:block">
                        <div class="bg-white border border-gray-300 shadow-lg rounded-md overflow-hidden pb-1">
                            <a href="{{ route('listings.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#eff2f7] font-bold">+ İlan Ver</a>
                            <a href="{{ route('listings.my') }}" class="block px-4 py-2 text-sm text-[#3B5999] font-bold hover:bg-[#eff2f7]">İlanlarım</a>
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-[#eff2f7]">Profilim</a>
                            
                            {{-- 🚀 YENİ: KURUMSAL YÖNETİM PANELİ GİRİŞİ --}}
                            @if(Auth::user()->isCorporate())
                                <a href="{{ route('corporate.dashboard') }}" class="block px-4 py-2 text-sm text-white bg-[#1d2a5b] hover:bg-[#2d4373] font-bold transition">
                                    <span class="mr-2">🏢</span> Kurumsal Panel
                                </a>
                            @endif
                            
                            @php
                                $compareList = session()->get('compare', []);
                                $compareCount = count($compareList);
                            @endphp
                            <a href="{{ route('compare.index') }}" class="flex justify-between items-center px-4 py-2 text-sm text-gray-700 hover:bg-[#eff2f7]">
                                <span><span class="mr-1">⚖️</span> Karşılaştırmalarım</span>
                                @if($compareCount > 0)
                                    <span class="bg-[#dc2626] text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $compareCount }}</span>
                                @endif
                            </a>

                            <div class="border-t border-gray-200 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Çıkış Yap</button>
                            </form>
                        </div>
                    </div>
                </div>  
            @endauth
        </div>
    </div>
</div>