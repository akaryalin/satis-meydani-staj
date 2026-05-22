<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mesajlar - Satış Meydanı</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .fb-input { height: 23px; padding: 2px 3px; border: 1px solid #1d2a5b; font-size: 11px; width: 150px; margin: 0; box-sizing: border-box; }
        .fb-btn { height: 23px; background-color: #4267b2; border: 1px solid #29487d; color: white; font-size: 11px; font-weight: bold; padding: 0 10px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 20px; }
        .fb-btn:hover { background-color: #365899; }
        .fb-btn-green { height: 23px; background-color: #42b72a; border: 1px solid #368a23; color: white; font-size: 11px; font-weight: bold; padding: 0 6px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 21px; text-decoration: none; display: inline-block; width: 100%; text-align: center; }
        .fb-btn-green:hover { background-color: #369e23; }
        .fb-btn-google { height: 23px; background-color: #dd4b39; border: 1px solid #c53727; color: white; font-size: 11px; font-weight: bold; padding: 0 10px; cursor: pointer; box-sizing: border-box; vertical-align: top; line-height: 21px; text-decoration: none; display: inline-block; text-align: center; }
        .fb-btn-google:hover { background-color: #c53727; color: white; text-decoration: none;}
        .fb-label { color: white; font-size: 12px; font-weight: normal; cursor: pointer; display: block; margin-bottom: 2px; line-height: 12px; }
        .btn-post-ad { background-color: #ffe838; color: #000; font-weight: bold; font-size: 12px; padding: 0 15px; height: 30px; line-height: 30px; text-decoration: none; display: inline-block; border: 1px solid #dcb808; border-radius: 3px; text-transform: uppercase; margin-right: 15px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .btn-post-ad:hover { background-color: #ffd600; text-decoration: none; color: #000; }
        .noti-scroll::-webkit-scrollbar { width: 6px; }
        .noti-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .noti-scroll::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .noti-scroll::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .msg-actions { opacity: 0; transition: opacity 0.2s ease-in-out; }
        .group:hover .msg-actions { opacity: 1; }
    </style>
</head>
<body class="bg-[#f0f2f5] font-sans antialiased text-gray-900">

    @php $starredIds = $starredIds ?? []; @endphp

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
                        $toplamOkunmamisMesaj = \App\Models\Message::where('receiver_id', Auth::id())->where('is_read', false)->count();
                    @endphp
                    
                    @if(auth()->user()->is_admin == 1)
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-[11px] font-bold px-3 py-1.5 rounded border border-red-800 transition shadow-sm ml-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1.5a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1.5zM3 4.5A1.5 1.5 0 0 1 4.5 3h7A1.5 1.5 0 0 1 13 4.5v2.384l-1.816-1.556a.5.5 0 0 0-.648.047L8 7.5l-2.536-2.125a.5.5 0 0 0-.648-.047L3 6.884V4.5zM2 8.309l3.436-2.946L8 7.5l2.564-2.137L14 8.308V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V8.309z"/></svg> Admin Paneli
                        </a>
                    @endif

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
                                        <button type="submit" class="w-full bg-[#f7f9fc] hover:bg-gray-100 text-[#1d2a5b] text-xs font-bold py-2 text-center transition">Tümünü Okundu İşaretle</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="relative flex items-center h-[40px] mr-4">
                        <a href="{{ route('chat.index') }}" class="relative text-white hover:text-[#ffe838] transition flex items-center h-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            @if($toplamOkunmamisMesaj > 0)
                                <span class="absolute top-1.5 -right-2 bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full border border-[#3B5999]">
                                    {{ $toplamOkunmamisMesaj }}
                                </span>
                            @endif
                        </a>
                    </div>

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

    <div class="w-[980px] mx-auto mt-6 mb-12">
        <div class="bg-white border border-gray-300 shadow-sm flex rounded-md h-[600px] overflow-hidden">
            
            <div class="w-[300px] bg-[#f5f6f7] border-r border-gray-300 flex flex-col flex-shrink-0">
                <div class="h-14 flex items-center justify-between px-4 border-b border-gray-200 bg-[#f5f6f7]">
                    <h2 class="text-[15px] font-bold text-[#1d2a5b]">Mesajlarım</h2>
                    <a href="{{ route('chat.starred') }}" class="text-[12px] text-gray-500 hover:text-[#ff8f00] font-bold flex items-center gap-1 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        Yıldızlı
                    </a>
                </div>

                <div class="flex-1 overflow-y-auto noti-scroll">
                    @if(isset($conversations) && $conversations->count() > 0)
                        @foreach($conversations as $conv)
                            @php
                                $karsiTaraf = $conv->sender_id === Auth::id() ? $conv->receiver : $conv->sender;
                                $sonMesaj = $conv->messages->last();
                                $okunmamisSayı = $conv->messages->where('user_id', '!=', Auth::id())->where('is_read', false)->count();
                                $aktifMi = isset($activeConversation) && $activeConversation->id === $conv->id;
                            @endphp
                            
                            <a href="{{ route('chat.show', $conv->id) }}" class="flex items-center p-3 border-b border-gray-200 cursor-pointer transition {{ $aktifMi ? 'bg-white border-l-[3px] border-l-[#3B5999]' : 'hover:bg-gray-50 border-l-[3px] border-l-transparent' }}">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-full {{ $aktifMi ? 'bg-[#e0f2f1] text-[#3B5999]' : 'bg-[#f0f2f5] text-gray-600' }} flex items-center justify-center font-bold border border-gray-200 uppercase">
                                        {{ mb_substr($karsiTaraf->name, 0, 2) }}
                                    </div>
                                    <span id="online-dot-sidebar-{{ $karsiTaraf->id }}" class="hidden absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                                </div>
                                <div class="ml-3 flex-1 overflow-hidden">
                                    <div class="flex justify-between items-center">
                                        <h3 class="font-bold text-[13px] {{ $aktifMi ? 'text-[#1d2a5b]' : 'text-gray-700' }} truncate">{{ $karsiTaraf->name }}</h3>
                                        @if($okunmamisSayı > 0)
                                            <span class="bg-[#dc2626] text-white text-[9px] font-bold rounded-full px-1.5 py-0.5">{{ $okunmamisSayı }}</span>
                                        @else
                                            <span class="text-[10px] text-gray-400">{{ $sonMesaj ? $sonMesaj->created_at->format('H:i') : '' }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[12px] text-gray-500 truncate mt-0.5 {{ $okunmamisSayı > 0 ? 'font-bold text-gray-800' : 'font-medium' }}">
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

            <div class="flex-1 bg-white flex flex-col relative overflow-hidden">
                @if(isset($activeConversation))
                    @php
                        $aktifKarsiTaraf = $activeConversation->sender_id === Auth::id() ? $activeConversation->receiver : $activeConversation->sender;
                    @endphp
                    
                    <div class="h-14 px-5 border-b border-gray-200 flex items-center justify-between bg-white flex-shrink-0 relative z-30">
                        <div class="flex items-center">
                            <div class="relative">
                                <div class="w-9 h-9 rounded-full bg-[#e0f2f1] text-[#3B5999] flex items-center justify-center font-bold text-[12px] border border-gray-200 uppercase">
                                    {{ mb_substr($aktifKarsiTaraf->name, 0, 2) }}
                                </div>
                                <span id="online-dot-header-{{ $aktifKarsiTaraf->id }}" class="hidden absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>
                            </div>
                            
                            <div class="ml-3 flex flex-col leading-tight">
                                <h2 class="font-bold text-[14px] text-[#1d2a5b] flex items-center gap-2">
                                    {{ $aktifKarsiTaraf->name }}
                                </h2>
                                
                                <div class="flex items-center gap-2 mt-0.5">
                                    @if($aktifKarsiTaraf->is_phone_verified)
                                        <span class="inline-flex items-center gap-0.5 text-[9px] font-bold text-green-600 bg-green-50 px-1.5 py-0 rounded border border-green-200" title="Telefon Onaylı">📱 Tel</span>
                                    @endif
                                    @if($aktifKarsiTaraf->email_verified_at)
                                        <span class="inline-flex items-center gap-0.5 text-[9px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0 rounded border border-blue-200" title="E-posta Onaylı">📧 Mail</span>
                                    @endif
                                    @if($aktifKarsiTaraf->average_response_time)
                                        <span class="inline-flex items-center gap-0.5 text-[9px] font-bold text-orange-600 bg-orange-50 px-1.5 py-0 rounded border border-orange-200" title="Ortalama Yanıt Süresi">⚡ {{ $aktifKarsiTaraf->average_response_time }} dk</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center text-gray-400 gap-3 relative group" id="chat-options-menu">
                            <button class="hover:text-[#1d2a5b] transition p-1 cursor-pointer">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                            </button>
                            <div class="absolute right-0 top-full w-44 bg-white border border-gray-200 shadow-lg rounded-md hidden group-hover:block z-50 overflow-hidden">
                                <button onclick="blockUser('{{ $aktifKarsiTaraf->id }}')" id="block-btn" class="w-full text-left px-4 py-2.5 text-[12px] text-red-600 hover:bg-red-50 font-bold border-b border-gray-100 transition">🚫 Kullanıcıyı Engelle</button>
                                <button onclick="openReportModal('{{ $aktifKarsiTaraf->id }}')" class="w-full text-left px-4 py-2.5 text-[12px] text-[#ff8f00] hover:bg-[#fff8e1] font-bold transition">⚠️ Şikayet Et</button>
                            </div>
                        </div>
                    </div>

                    @if($activeConversation->listing)
                        @php
                            $ilanAktifMi = true;
                            if (isset($activeConversation->listing->is_active) && $activeConversation->listing->is_active == 0) { $ilanAktifMi = false; }
                            if (isset($activeConversation->listing->status) && !in_array($activeConversation->listing->status, ['active', 'aktif', 'yayında', 1])) { $ilanAktifMi = false; }
                        @endphp

                        @if($ilanAktifMi)
                            <div class="bg-[#f8f9fa] border-b border-gray-300 px-5 py-2.5 flex items-center justify-between flex-shrink-0 shadow-sm z-20 relative">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-white rounded border border-gray-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        <img src="{{ asset('storage/' . ($activeConversation->listing->image ?? 'default.png')) }}" onerror="this.src='https://via.placeholder.com/150?text=Urun'" class="w-full h-full object-cover" alt="Ürün">
                                    </div>
                                    <div class="flex flex-col">
                                        <a href="{{ route('listings.show', $activeConversation->listing->id) }}" class="text-[13px] font-bold text-[#1d2a5b] hover:text-[#3B5999] hover:underline line-clamp-1 transition">{{ $activeConversation->listing->title }}</a>
                                        <span class="text-[14px] font-black text-[#42b72a] mt-0.5">{{ number_format($activeConversation->listing->price ?? 0, 0, ',', '.') }} TL</span>
                                    </div>
                                </div>
                                <div><a href="{{ route('listings.show', $activeConversation->listing->id) }}" class="text-[11px] font-bold text-[#3B5999] bg-white border border-[#3B5999] px-3 py-1.5 rounded hover:bg-[#e0f2f1] transition whitespace-nowrap">İlanı İncele</a></div>
                            </div>
                        @else
                            <div class="bg-gray-100 border-b border-gray-300 px-5 py-2.5 flex items-center justify-between flex-shrink-0 shadow-sm z-20 relative opacity-80">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-white rounded border border-gray-200 overflow-hidden flex-shrink-0 flex items-center justify-center relative">
                                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center z-10"><span class="text-white text-[9px] font-black tracking-widest transform -rotate-12">PASİF</span></div>
                                        <img src="{{ asset('storage/' . ($activeConversation->listing->image ?? 'default.png')) }}" onerror="this.src='https://via.placeholder.com/150?text=Urun'" class="w-full h-full object-cover grayscale" alt="Ürün">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[13px] font-bold text-gray-500 line-clamp-1">{{ $activeConversation->listing->title }}</span>
                                        <span class="text-[12px] font-bold text-red-500 mt-0.5">Bu ilan artık yayında değil.</span>
                                    </div>
                                </div>
                                <div><button disabled class="text-[11px] font-bold text-gray-400 bg-gray-200 border border-gray-300 px-3 py-1.5 rounded cursor-not-allowed whitespace-nowrap">İlan Kapalı</button></div>
                            </div>
                        @endif
                    @else
                        <div class="bg-[#fef2f2] border-b border-[#fecaca] px-5 py-2 flex-shrink-0 flex items-center gap-2 z-20 relative">
                            <span class="text-red-500">⚠️</span>
                            <p class="text-[12px] text-red-600 font-bold">Bu ilan sistemden tamamen silinmiş.</p>
                        </div>
                    @endif

                    <div id="security-warning" class="hidden absolute top-[125px] left-0 w-full bg-[#fff8e1] border-b border-[#ffe082] text-[#ff8f00] px-5 py-2 flex items-center justify-between z-40 shadow-sm transition-all duration-300">
                        <div class="flex items-start gap-2">
                            <span class="text-lg mt-0.5">🛡️</span>
                            <div class="flex flex-col">
                                <span class="text-[11px] font-black uppercase tracking-wider">Güvenlik İpucu</span>
                                <span class="text-[11px] font-medium leading-tight mt-0.5">Lütfen güvenliğiniz için ürünü görmeden <strong class="text-red-500">kapora veya ön ödeme</strong> göndermeyiniz.</span>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('security-warning').classList.add('hidden')" class="text-[#ff8f00] hover:text-red-600 transition p-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div id="chat-messages" class="flex-1 overflow-y-auto p-5 space-y-4 bg-white noti-scroll">
                        @foreach($activeConversation->messages as $mesaj)
                            @if($mesaj->user_id !== Auth::id())
                                <div class="flex justify-start items-end gap-2 group relative" id="msg-container-{{ $mesaj->id }}">
                                    <div class="w-7 h-7 rounded-full bg-[#e0f2f1] text-[#3B5999] flex items-center justify-center font-bold text-[10px] mb-4 flex-shrink-0 uppercase self-end">
                                        {{ mb_substr($aktifKarsiTaraf->name, 0, 2) }}
                                    </div>
                                    <div class="flex items-end gap-2">
                                        <div>
                                            <div class="bg-[#F1F0F0] border border-gray-200 text-gray-800 px-4 py-2 rounded-2xl rounded-bl-none max-w-[400px]">
                                                @if($mesaj->is_deleted)
                                                    <p class="text-[13px] leading-relaxed italic text-gray-500" id="msg-body-{{ $mesaj->id }}">🚫 Bu mesaj silindi.</p>
                                                @else
                                                    <p class="text-[13px] leading-relaxed" id="msg-body-{{ $mesaj->id }}">{{ $mesaj->body }}</p>
                                                @endif
                                            </div>
                                            <span class="text-[10px] text-gray-400 block mt-1 ml-1" id="msg-time-{{ $mesaj->id }}">
                                                {{ $mesaj->created_at->format('H:i') }} 
                                                @if($mesaj->is_edited) <span class="italic ml-1">(düzenlendi)</span> @endif
                                            </span>
                                        </div>
                                        @if(!$mesaj->is_deleted)
                                        <div class="msg-actions flex flex-col justify-center gap-2 mb-4">
                                            <button onclick="toggleStar('{{ $mesaj->id }}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">
                                                <svg id="star-icon-{{ $mesaj->id }}" class="w-4 h-4" fill="{{ in_array($mesaj->id, $starredIds) ? '#ff8f00' : 'none' }}" stroke="{{ in_array($mesaj->id, $starredIds) ? '#ff8f00' : 'currentColor' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="flex justify-end group" id="msg-container-{{ $mesaj->id }}">
                                    @if(!$mesaj->is_deleted)
                                        <div class="msg-actions mr-2 flex flex-col justify-center gap-2">
                                            <button onclick="toggleStar('{{ $mesaj->id }}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">
                                                <svg id="star-icon-{{ $mesaj->id }}" class="w-4 h-4" fill="{{ in_array($mesaj->id, $starredIds) ? '#ff8f00' : 'none' }}" stroke="{{ in_array($mesaj->id, $starredIds) ? '#ff8f00' : 'currentColor' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                            </button>
                                            <button onclick="editMessage('{{ $mesaj->id }}')" class="text-gray-400 hover:text-blue-500 transition" title="Düzenle">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </button>
                                            <button onclick="deleteMessage('{{ $mesaj->id }}')" class="text-gray-400 hover:text-red-500 transition" title="Sil">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="bg-[#3B5999] text-white px-4 py-2 rounded-2xl rounded-br-none max-w-[400px] shadow-sm {{ $mesaj->is_deleted ? 'bg-gray-400' : '' }}">
                                            @if($mesaj->is_deleted)
                                                <p class="text-[13px] leading-relaxed italic" id="msg-body-{{ $mesaj->id }}">🚫 Bu mesaj silindi.</p>
                                            @else
                                                <p class="text-[13px] leading-relaxed" id="msg-body-{{ $mesaj->id }}">{{ $mesaj->body }}</p>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-gray-400 block mt-1 text-right mr-1" id="msg-time-{{ $mesaj->id }}">
                                            {{ $mesaj->created_at->format('H:i') }} 
                                            @if($mesaj->is_edited && !$mesaj->is_deleted) <span class="italic mr-1">(düzenlendi)</span> @endif
                                            <span class="message-tick" data-msg-id="{{ $mesaj->id }}">
                                                {!! $mesaj->is_read ? '<span style="color: #3b82f6; font-weight: bold;">✓✓</span>' : '✓' !!}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div id="typing-indicator" class="hidden px-5 pb-2 text-[11px] text-gray-400 font-medium italic flex items-center gap-1 bg-white w-full">
                        <span class="typing-name text-[#3B5999] font-bold">{{ $aktifKarsiTaraf->name }}</span> yazıyor
                        <span class="flex gap-0.5 ml-1 mt-1">
                            <span class="w-1 h-1 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0s"></span>
                            <span class="w-1 h-1 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                            <span class="w-1 h-1 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
                        </span>
                    </div>

                    @php
                        $isSeller = false;
                        if($activeConversation->listing) {
                            $isSeller = Auth::id() === $activeConversation->listing->user_id;
                        }
                    @endphp
                    <div class="px-5 pb-2 pt-2 bg-[#fcfcfc] flex gap-2 overflow-x-auto no-scrollbar border-t border-gray-200 w-full flex-shrink-0">
                        @if($isSeller)
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Evet, hala satılık.</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Maalesef takas düşünmüyorum.</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Kargo yapabilirim.</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Elden teslim edebilirim.</button>
                        @else
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Hala satılık mı?</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Son fiyat ne olur?</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Nerede buluşabiliriz?</button>
                            <button type="button" class="quick-reply-btn whitespace-nowrap px-4 py-1.5 bg-white hover:bg-gray-100 text-[#1d2a5b] text-[12px] rounded-full font-bold transition border border-gray-300 shadow-sm">Takas düşünür müsünüz?</button>
                        @endif
                    </div>

                    <form id="chat-form" action="{{ route('chat.store', $activeConversation->id) }}" method="POST" class="p-3 bg-[#fcfcfc] border-t border-gray-200 flex items-center gap-3 flex-shrink-0 m-0">
                        @csrf
                        <button type="button" class="text-gray-400 hover:text-[#3B5999] transition">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 00-5.656-5.656l-6.415 6.414a6 6 0 108.486 8.486L20.5 13"/></svg>
                        </button>
                        <input id="chat-input" type="text" name="body" placeholder="Bir mesaj yazın..." class="flex-1 bg-white border border-gray-300 rounded-full px-4 py-2 text-[13px] focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999] text-gray-700 shadow-inner" required autocomplete="off">
                        <button type="submit" class="bg-[#3B5999] hover:bg-[#29487d] text-white px-5 py-2 text-[13px] font-bold rounded-full transition-all shadow-sm">
                            Gönder
                        </button>
                    </form>
                
                @else
                    <div class="flex-1 flex flex-col items-center justify-center bg-[#fcfcfc]">
                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <h3 class="text-gray-500 font-medium">Okumak için soldan bir mesaj seçin.</h3>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <div id="report-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9999] flex items-center justify-center transition-opacity">
        <div class="bg-white rounded-lg shadow-xl w-[400px] overflow-hidden transform transition-all">
            <div class="bg-red-50 px-4 py-3 border-b border-red-100 flex justify-between items-center">
                <h3 class="font-bold text-red-700 flex items-center gap-2">⚠️ Kullanıcıyı Şikayet Et</h3>
                <button onclick="closeReportModal()" class="text-gray-400 hover:text-red-500 font-black text-lg leading-none">&times;</button>
            </div>
            <div class="p-4">
                <label class="block text-[12px] font-bold text-[#1d2a5b] mb-1">Şikayet Nedeni (Zorunlu):</label>
                <select id="report-reason" class="w-full border border-gray-300 rounded p-2 text-sm focus:outline-none focus:border-[#3B5999] bg-white">
                    <option value="Dolandırıcılık / Sahtekarlık Teşebbüsü">Dolandırıcılık / Sahtekarlık Teşebbüsü</option>
                    <option value="Küfür / Hakaret / Taciz">Küfür / Hakaret / Taciz</option>
                    <option value="Spam / Sürekli Reklam Mesajı">Spam / Sürekli Reklam Mesajı</option>
                    <option value="Sahte İlan / Yanıltıcı Bilgi">Sahte İlan / Yanıltıcı Bilgi</option>
                    <option value="Diğer Nedenler">Diğer (Lütfen aşağıda açıklayın)</option>
                </select>

                <label class="block text-[12px] font-bold text-[#1d2a5b] mt-4 mb-1">Ek Detaylar (İsteğe Bağlı):</label>
                <textarea id="report-details" rows="3" class="w-full border border-gray-300 rounded p-2 text-sm focus:outline-none focus:border-[#3B5999]" placeholder="Yöneticilerin incelemesi için eklemek istedikleriniz..."></textarea>
            </div>
            <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 flex justify-end gap-2">
                <button onclick="closeReportModal()" class="px-4 py-1.5 bg-white border border-gray-300 rounded text-gray-700 text-sm font-bold hover:bg-gray-100 transition shadow-sm">İptal</button>
                <button onclick="submitReport()" class="px-4 py-1.5 bg-red-600 text-white rounded text-sm font-bold hover:bg-red-700 transition shadow-sm">İhbarı Gönder</button>
            </div>
        </div>
    </div>

    <script>
        const myUserId = parseInt("{{ Auth::id() }}");
        const conversationId = "{{ isset($activeConversation) ? $activeConversation->id : '' }}";
        const karsiTarafInitials = "{{ isset($aktifKarsiTaraf) ? mb_substr($aktifKarsiTaraf->name, 0, 2) : 'XX' }}";

        let currentReportUserId = null;
        function openReportModal(targetUserId) {
            currentReportUserId = targetUserId;
            document.getElementById('report-modal').classList.remove('hidden');
        }
        function closeReportModal() {
            document.getElementById('report-modal').classList.add('hidden');
            currentReportUserId = null;
            document.getElementById('report-details').value = '';
            document.getElementById('report-reason').selectedIndex = 0;
        }
        function submitReport() {
            if(!currentReportUserId) return;
            
            let finalReason = document.getElementById('report-reason').value;
            let details = document.getElementById('report-details').value;
            if(details.trim() !== '') finalReason += ' | Ek Detay: ' + details;

            let submitBtn = document.querySelector('#report-modal button.bg-red-600');
            let originalText = submitBtn.innerText;
            submitBtn.innerText = 'Gönderiliyor...';
            submitBtn.disabled = true;

            fetch(`/chat/report/${currentReportUserId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ reason: finalReason })
            }).then(res => res.json()).then(data => {
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
                
                if(data.success) {
                    alert('Şikayetiniz yöneticilere iletildi.');
                    closeReportModal();
                } else {
                    alert('VERİTABANI HATASI:\n' + data.error_message);
                }
            }).catch(err => {
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
                console.error(err);
            });
        }

        // TELEFON NUMARASI MASKESİ
        function applyPhoneMasking() {
            const phoneRegex = /\b(0?\s*5[0-9]{2})[\s\-]*([0-9]{3})[\s\-]*([0-9]{2})[\s\-]*([0-9]{2})\b/g;
            document.querySelectorAll('[id^="msg-body-"]').forEach(el => {
                if (!el.hasAttribute('data-masked') && !el.innerHTML.includes('masked-phone')) {
                    let originalHtml = el.innerHTML;
                    if(phoneRegex.test(originalHtml)) {
                        phoneRegex.lastIndex = 0;
                        let newHtml = originalHtml.replace(phoneRegex, function(match) {
                            let cleanNum = match.replace(/[\s\-]/g, '');
                            if(cleanNum.length === 10 && cleanNum.startsWith('5')) cleanNum = '0' + cleanNum;
                            let prefix = cleanNum.substring(0, 4);
                            return `<span class="inline-flex items-center bg-[#e0f2f1] border border-[#b2dfdb] px-2 py-0.5 rounded-md mx-1 masked-phone">
                                        <span class="font-mono font-bold text-[#1d2a5b] tracking-wider phone-text">${prefix} *** ** **</span>
                                        <button type="button" class="ml-2 text-[10px] bg-[#3B5999] text-white px-2 py-0.5 rounded shadow-sm hover:bg-[#1d2a5b] transition" onclick="revealPhone(this, '${cleanNum}')">👁️ Gör</button>
                                    </span>`;
                        });
                        el.innerHTML = newHtml;
                        el.setAttribute('data-masked', 'true');
                    }
                }
            });
        }
        window.revealPhone = function(btn, number) {
            let textSpan = btn.parentElement.querySelector('.phone-text');
            textSpan.innerText = number.replace(/(\d{4})(\d{3})(\d{2})(\d{2})/, '$1 $2 $3 $4');
            textSpan.classList.add('text-[#42b72a]');
            btn.remove();
        };

        function toggleStar(msgId) {
            fetch(`/chat/message/${msgId}/star`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
            }).then(res => res.json()).then(data => {
                if(data.success) {
                    let icon = document.getElementById('star-icon-' + msgId);
                    if(data.status === 'starred') {
                        icon.setAttribute('fill', '#ff8f00'); icon.setAttribute('stroke', '#ff8f00');
                    } else {
                        icon.setAttribute('fill', 'none'); icon.setAttribute('stroke', 'currentColor');
                    }
                }
            });
        }

        function blockUser(targetUserId) {
            if(confirm('Bu kullanıcıyı engellemek istediğinize emin misiniz?')) {
                fetch(`/chat/block/${targetUserId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        if(data.status === 'blocked') document.getElementById('block-btn').innerHTML = '✅ Engeli Kaldır';
                        else document.getElementById('block-btn').innerHTML = '🚫 Kullanıcıyı Engelle';
                    } else {
                        alert(data.error || 'Hata oluştu.');
                    }
                });
            }
        }

        function deleteMessage(msgId) {
            if(confirm('Bu mesajı silmek istediğinize emin misiniz?')) {
                fetch(`/chat/message/${msgId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        let bodyEl = document.getElementById('msg-body-' + msgId);
                        if(bodyEl) {
                            bodyEl.innerText = '🚫 Bu mesaj silindi.'; bodyEl.classList.add('italic', 'text-gray-500');
                            bodyEl.closest('.group').querySelector('.msg-actions').style.display = 'none';
                        }
                    }
                });
            }
        }

        function editMessage(msgId) {
            let bodyEl = document.getElementById('msg-body-' + msgId);
            let newText = prompt('Mesajınızı düzenleyin:', bodyEl.innerText);
            if(newText && newText !== bodyEl.innerText) {
                fetch(`/chat/message/${msgId}`, {
                    method: 'PUT', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Content-Type': 'application/json' }, body: JSON.stringify({ body: newText })
                }).then(res => res.json()).then(data => {
                    if(data.success) {
                        bodyEl.innerText = newText;
                        applyPhoneMasking();
                    }
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chat-messages');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const securityWarning = document.getElementById('security-warning');
            
            applyPhoneMasking();

            // 🚀 GEÇMİŞ MESAJLARI YÜKLEME (INFINITE SCROLL) MOTORU
            let offset = 50; 
            let isFetching = false;
            let hasMore = true;

            if(chatBox && conversationId !== "") {
                chatBox.addEventListener('scroll', function() {
                    // Kullanıcı en yukarı kaydırdıysa (scrollTop === 0) ve yeni mesaj varsa
                    if(chatBox.scrollTop === 0 && !isFetching && hasMore) {
                        isFetching = true;
                        
                        // Ekrana yükleniyor efekti bas
                        let loadingEl = document.createElement('div');
                        loadingEl.id = 'loading-messages';
                        loadingEl.className = 'text-center py-2 text-xs text-gray-400 font-bold';
                        loadingEl.innerHTML = '⏳ Eski mesajlar yükleniyor...';
                        chatBox.prepend(loadingEl);

                        // Ekranın mevcut yüksekliğini kaydet ki mesajlar gelince tepeye zıplamasın
                        let oldScrollHeight = chatBox.scrollHeight;

                        fetch(`/chat/conversation/${conversationId}/load-more?offset=${offset}`, {
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('loading-messages').remove();
                            
                            if(data.messages && data.messages.length > 0) {
                                let messagesHtml = '';
                                
                                // Gelen veriyi HTML'e çeviriyoruz
                                data.messages.forEach(msg => {
                                    const isMine = msg.user_id === myUserId;
                                    const isStarred = data.starredIds.includes(msg.id);
                                    const time = new Date(msg.created_at).toLocaleTimeString('tr-TR', {hour: '2-digit', minute:'2-digit'});
                                    const editedHtml = msg.is_edited && !msg.is_deleted ? '<span class="italic ml-1">(düzenlendi)</span>' : '';
                                    const bodyHtml = msg.is_deleted ? `<p class="text-[13px] leading-relaxed italic text-gray-500" id="msg-body-${msg.id}">🚫 Bu mesaj silindi.</p>` : `<p class="text-[13px] leading-relaxed" id="msg-body-${msg.id}">${msg.body}</p>`;
                                    
                                    let starSvg = isStarred 
                                        ? `<svg id="star-icon-${msg.id}" class="w-4 h-4" fill="#ff8f00" stroke="#ff8f00" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>`
                                        : `<svg id="star-icon-${msg.id}" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>`;

                                    if(!isMine) {
                                        messagesHtml += `
                                        <div class="flex justify-start items-end gap-2 group relative" id="msg-container-${msg.id}">
                                            <div class="w-7 h-7 rounded-full bg-[#e0f2f1] text-[#3B5999] flex items-center justify-center font-bold text-[10px] mb-4 flex-shrink-0 uppercase self-end">
                                                ${karsiTarafInitials}
                                            </div>
                                            <div class="flex items-end gap-2">
                                                <div>
                                                    <div class="bg-[#F1F0F0] border border-gray-200 text-gray-800 px-4 py-2 rounded-2xl rounded-bl-none max-w-[400px]">
                                                        ${bodyHtml}
                                                    </div>
                                                    <span class="text-[10px] text-gray-400 block mt-1 ml-1" id="msg-time-${msg.id}">${time} ${editedHtml}</span>
                                                </div>
                                                ${!msg.is_deleted ? `<div class="msg-actions flex flex-col justify-center gap-2 mb-4"><button onclick="toggleStar('${msg.id}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">${starSvg}</button></div>` : ''}
                                            </div>
                                        </div>`;
                                    } else {
                                        let readTick = msg.is_read ? '<span style="color: #3b82f6; font-weight: bold;">✓✓</span>' : '✓';
                                        messagesHtml += `
                                        <div class="flex justify-end group" id="msg-container-${msg.id}">
                                            ${!msg.is_deleted ? `<div class="msg-actions mr-2 flex flex-col justify-center gap-2">
                                                <button onclick="toggleStar('${msg.id}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">${starSvg}</button>
                                                <button onclick="editMessage('${msg.id}')" class="text-gray-400 hover:text-blue-500 transition" title="Düzenle">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                </button>
                                                <button onclick="deleteMessage('${msg.id}')" class="text-gray-400 hover:text-red-500 transition" title="Sil">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>` : ''}
                                            <div>
                                                <div class="bg-[#3B5999] text-white px-4 py-2 rounded-2xl rounded-br-none max-w-[400px] shadow-sm ${msg.is_deleted ? 'bg-gray-400' : ''}">
                                                    ${bodyHtml}
                                                </div>
                                                <span class="text-[10px] text-gray-400 block mt-1 text-right mr-1" id="msg-time-${msg.id}">
                                                    ${time} ${editedHtml} <span class="message-tick" data-msg-id="${msg.id}">${readTick}</span>
                                                </span>
                                            </div>
                                        </div>`;
                                    }
                                });
                                
                                // Yeni mesajları en üste ekle
                                chatBox.insertAdjacentHTML('afterbegin', messagesHtml);
                                offset += data.messages.length; // Sayacı güncelle
                                
                                // Kullanıcıyı olduğu yerde tut (zıplamasını engelle)
                                chatBox.scrollTop = chatBox.scrollHeight - oldScrollHeight;
                                
                                // Geçmiş mesajlarda da telefon numarası varsa Avcı'yı çalıştır
                                applyPhoneMasking();
                                
                            } else {
                                hasMore = false; // Artık veritabanında eski mesaj kalmadı
                                let endEl = document.createElement('div');
                                endEl.className = 'text-center py-3 text-xs text-gray-300 font-bold';
                                endEl.innerHTML = '— Sohbetin Başı —';
                                chatBox.prepend(endEl);
                            }
                            
                            isFetching = false;
                        }).catch(err => {
                            isFetching = false;
                            console.error("Mesajlar yüklenemedi", err);
                        });
                    }
                });
            }

            const riskyWords = ['kapora', 'iban', 'eft', 'havale', 'kargo', 'ön ödeme'];
            let warningTriggered = false;

            function checkSecurityKeywords(text) {
                if(warningTriggered) return; 
                const lowerText = text.toLowerCase();
                const hasRisk = riskyWords.some(word => lowerText.includes(word));
                if(hasRisk && securityWarning) {
                    securityWarning.classList.remove('hidden');
                    warningTriggered = true;
                    setTimeout(() => { securityWarning.classList.add('hidden'); }, 10000);
                }
            }

            if(chatInput) {
                chatInput.addEventListener('input', function() { checkSecurityKeywords(this.value); });
            }

            document.querySelectorAll('.quick-reply-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if(chatInput && chatForm) {
                        chatInput.value = this.innerText;
                        chatForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                    }
                });
            });

            let typingTimer;
            if(chatInput) {
                chatInput.addEventListener('keydown', function() {
                    if(window.Echo && conversationId !== "") {
                        window.Echo.private('conversation.' + conversationId).whisper('typing', { user: myUserId });
                    }
                });
            }

            function scrollToBottom() { if(chatBox) chatBox.scrollTop = chatBox.scrollHeight; }
            scrollToBottom();

            if(chatForm) {
                chatForm.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    let body = chatInput.value;
                    if(body.trim() === '') return;

                    checkSecurityKeywords(body);

                    const time = new Date().toLocaleTimeString('tr-TR', {hour: '2-digit', minute:'2-digit'});
                    const tempId = 'temp-' + Date.now(); 
                    
                    const html = `
                        <div class="flex justify-end group" id="msg-container-${tempId}">
                            <div class="msg-actions mr-2 flex flex-col justify-center gap-2" id="temp-actions-${tempId}" style="display:none;"></div>
                            <div>
                                <div class="bg-[#3B5999] text-white px-4 py-2 rounded-2xl rounded-br-none max-w-[400px] shadow-sm">
                                    <p class="text-[13px] leading-relaxed" id="msg-body-${tempId}">${body}</p>
                                </div>
                                <span class="text-[10px] text-gray-400 block mt-1 text-right mr-1" id="msg-time-${tempId}">${time} <span class="message-tick" id="tick-${tempId}">✓</span></span>
                            </div>
                        </div>`;
                    chatBox.insertAdjacentHTML('beforeend', html);
                    scrollToBottom();
                    chatInput.value = '';
                    
                    applyPhoneMasking();

                    fetch(chatForm.action, {
                        method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Content-Type': 'application/json' }, body: JSON.stringify({ body: body })
                    }).then(res => res.json()).then(data => {
                        if(data && data.id) {
                            document.getElementById(`msg-container-${tempId}`).id = `msg-container-${data.id}`;
                            document.getElementById(`msg-body-${tempId}`).id = `msg-body-${data.id}`;
                            document.getElementById(`tick-${tempId}`).innerHTML = '✓✓';
                            let actionsDiv = document.getElementById(`temp-actions-${tempId}`);
                            if(actionsDiv) {
                                actionsDiv.innerHTML = `
                                    <button onclick="toggleStar('${data.id}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">
                                        <svg id="star-icon-${data.id}" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    </button>
                                    <button onclick="editMessage('${data.id}')" class="text-gray-400 hover:text-blue-500 transition" title="Düzenle">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button onclick="deleteMessage('${data.id}')" class="text-gray-400 hover:text-red-500 transition" title="Sil">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                `;
                                actionsDiv.style.display = 'flex';
                            }
                        }
                    });
                });
            }

            setTimeout(() => {
                if(window.Echo) {

                    // 1. 🚀 KÜRESEL RADAR (ŞARTSIZ ŞURTSUZ ÇALIŞIR)
                    window.Echo.private('user.' + myUserId)
                        .listen('MessageSent', (e) => {
                            
                            // Konsola yazar ki çalışıp çalışmadığını anlayalım
                            console.log('🚨 RADAR YAKALADI! Gelen Mesaj:', e);
                            
                            if(conversationId !== e.message.conversation_id.toString()) {
                                
                                // A) Üst Menüdeki Navbar Balonunu Arttır
                                let navLink = document.querySelector(`a[href="{{ route('chat.index') }}"]`);
                                if(navLink) {
                                    let navBadge = navLink.querySelector('.bg-red-500');
                                    if(navBadge) {
                                        navBadge.innerText = parseInt(navBadge.innerText) + 1;
                                    } else {
                                        navLink.innerHTML += `<span class="absolute top-1.5 -right-2 bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full border border-[#3B5999]">1</span>`;
                                    }
                                }

                                // B) Sol Listedeki Mesaj Özeti ve Kırmızı Okunmamış Rozetini Güncelle
                                let sidebarUrl = `{{ url('/chat/show') }}/${e.message.conversation_id}`;
                                let sidebarLink = document.querySelector(`a[href="${sidebarUrl}"]`);
                                
                                if(sidebarLink) {
                                    let preview = sidebarLink.querySelector('p');
                                    if(preview) {
                                        preview.innerText = e.message.body;
                                        preview.classList.remove('font-medium');
                                        preview.classList.add('font-bold', 'text-gray-800');
                                    }
                                    
                                    let unreadBadge = sidebarLink.querySelector('.bg-\\[\\#dc2626\\]');
                                    if(unreadBadge) {
                                        unreadBadge.innerText = parseInt(unreadBadge.innerText) + 1;
                                    } else {
                                        let timeSpan = sidebarLink.querySelector('.text-gray-400');
                                        if(timeSpan) {
                                            timeSpan.outerHTML = `<span class="bg-[#dc2626] text-white text-[9px] font-bold rounded-full px-1.5 py-0.5">1</span>`;
                                        }
                                    }
                                } else {
                                    window.location.reload();
                                }
                            }
                        });

                    // 2. AKTİF ODA DİNLEYİCİSİ
                    if(conversationId !== "") {
                        window.Echo.private('conversation.' + conversationId)
                            .listen('MessageSent', (e) => {
                                if(e.message.user_id !== myUserId) {
                                    const time = new Date(e.message.created_at).toLocaleTimeString('tr-TR', {hour: '2-digit', minute:'2-digit'});
                                    const indicator = document.getElementById('typing-indicator');
                                    if(indicator) indicator.classList.add('hidden');

                                    const html = `
                                        <div class="flex justify-start items-end gap-2 group relative" id="msg-container-${e.message.id}">
                                            <div class="w-7 h-7 rounded-full bg-[#e0f2f1] text-[#3B5999] flex items-center justify-center font-bold text-[10px] mb-4 uppercase">${karsiTarafInitials}</div>
                                            <div class="flex items-end gap-2">
                                                <div>
                                                    <div class="bg-[#F1F0F0] text-gray-800 px-4 py-2 rounded-2xl rounded-bl-none max-w-[400px]">
                                                        <p class="text-[13px] leading-relaxed" id="msg-body-${e.message.id}">${e.message.body}</p>
                                                    </div>
                                                    <span class="text-[10px] text-gray-400 block mt-1 ml-1" id="msg-time-${e.message.id}">${time}</span>
                                                </div>
                                                <div class="msg-actions flex flex-col justify-center gap-2 mb-4">
                                                    <button onclick="toggleStar('${e.message.id}')" class="text-gray-400 hover:text-[#ff8f00] transition" title="Yıldızla">
                                                        <svg id="star-icon-${e.message.id}" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>`;
                                    chatBox.insertAdjacentHTML('beforeend', html);
                                    scrollToBottom();
                                    applyPhoneMasking();
                                    fetch("{{ route('chat.markRead', $activeConversation->id ?? 0) }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Content-Type': 'application/json' }});
                                }
                            })
                            .listen('.MessageRead', () => { document.querySelectorAll('.message-tick').forEach(tick => { tick.innerHTML = '✓✓'; tick.style.color = '#3b82f6'; tick.style.fontWeight = 'bold'; }); })
                            .listen('MessageDeleted', (e) => { let bodyEl = document.getElementById('msg-body-' + e.messageId); if(bodyEl) { bodyEl.innerText = '🚫 Bu mesaj silindi.'; bodyEl.classList.add('italic', 'text-gray-500'); }})
                            .listen('MessageEdited', (e) => { let bodyEl = document.getElementById('msg-body-' + e.message.id); if(bodyEl) { bodyEl.innerText = e.message.body; applyPhoneMasking(); }})
                            .listenForWhisper('typing', () => {
                                const indicator = document.getElementById('typing-indicator');
                                if(indicator) { indicator.classList.remove('hidden'); scrollToBottom(); clearTimeout(typingTimer); typingTimer = setTimeout(() => { indicator.classList.add('hidden'); }, 2000); }
                            });
                    }

                    // 3. SİTE GENELİ ONLINE / OFFLINE
                    window.Echo.join('chat')
                        .here((users) => { users.forEach(user => { let sDot = document.getElementById('online-dot-sidebar-' + user.id); let hDot = document.getElementById('online-dot-header-' + user.id); if(sDot) sDot.classList.remove('hidden'); if(hDot) hDot.classList.remove('hidden'); }); })
                        .joining((user) => { let sDot = document.getElementById('online-dot-sidebar-' + user.id); let hDot = document.getElementById('online-dot-header-' + user.id); if(sDot) sDot.classList.remove('hidden'); if(hDot) hDot.classList.remove('hidden'); })
                        .leaving((user) => { let sDot = document.getElementById('online-dot-sidebar-' + user.id); let hDot = document.getElementById('online-dot-header-' + user.id); if(sDot) sDot.classList.add('hidden'); if(hDot) hDot.classList.add('hidden'); });
                }
            }, 500);
        });
    </script>
</body>
</html>