<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurumsal Yönetim Merkezi - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .glass-header { backdrop-filter: blur(12px); background-color: rgba(255, 255, 255, 0.9); }
    </style>
</head>
<body class="bg-[#f8fafc] font-sans flex h-screen overflow-hidden text-slate-800">

    <div class="w-64 bg-[#0f172a] text-slate-300 flex flex-col h-full shadow-2xl z-20 transition-all">
        <div class="h-20 flex items-center px-6 border-b border-slate-800 bg-[#0b1121]">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3 shadow-lg shadow-blue-500/30">
                <i class="fas fa-building text-white text-xl"></i>
            </div>
            <div>
                <span class="text-xl font-black text-white tracking-tight leading-none block">SatışMeydanı</span>
                <span class="text-[10px] font-bold text-blue-400 uppercase tracking-widest">Kurumsal Panel</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-6 px-3">
            <div class="text-[11px] font-bold text-slate-500 px-3 mb-3 uppercase tracking-wider">Menü</div>
            
            <button id="btn-ozet" onclick="switchTab('ozet', this)" class="tab-btn w-full flex items-center px-4 py-3 bg-blue-600/10 text-blue-400 font-bold text-sm rounded-lg transition mb-1 border border-blue-500/20 shadow-sm">
                <i class="fas fa-chart-pie w-6 text-center"></i> Sistem Özeti
            </button>
            
            <button id="btn-ilanlar" onclick="switchTab('ilanlar', this)" class="tab-btn w-full flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white text-slate-400 font-medium text-sm rounded-lg transition mb-1 border border-transparent">
                <i class="fas fa-car w-6 text-center"></i> İlan Yönetimi
            </button>

            <button id="btn-satilanlar" onclick="switchTab('satilanlar', this)" class="tab-btn w-full flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white text-slate-400 font-medium text-sm rounded-lg transition mb-1 border border-transparent">
                <i class="fas fa-check-double w-6 text-center"></i> Satılan İlanlar
            </button>
            
            <button id="btn-personeller" onclick="switchTab('personeller', this)" class="tab-btn w-full flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white text-slate-400 font-medium text-sm rounded-lg transition mb-1 border border-transparent">
                <i class="fas fa-users-cog w-6 text-center"></i> Danışman Yönetimi
            </button>

            <button id="btn-mesajlar" onclick="switchTab('mesajlar', this)" class="tab-btn w-full flex items-center px-4 py-3 hover:bg-slate-800 hover:text-white text-slate-400 font-medium text-sm rounded-lg transition mb-1 border border-transparent justify-between">
                <div class="flex items-center">
                    <i class="fas fa-inbox w-6 text-center"></i> Mesaj Havuzu
                </div>
                @if($unreadMessagesCount > 0)
                <span class="bg-red-500 shadow-lg shadow-red-500/40 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ $unreadMessagesCount }}</span>
                @endif
            </button>
        </div>

        <div class="p-4 border-t border-slate-800 bg-[#0b1121]">
            <a href="/" class="flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-3 px-4 rounded-lg transition text-sm border border-slate-700">
                <i class="fas fa-sign-out-alt"></i> Siteye Dön
            </a>
        </div>
    </div>

    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        
        <header class="h-20 glass-header border-b border-slate-200 flex items-center justify-between px-8 shadow-sm z-10 sticky top-0">
            <div>
                <h1 id="header-title" class="text-2xl font-black text-slate-800 tracking-tight">Sistem Özeti</h1>
                <p id="header-subtitle" class="text-xs font-medium text-slate-500 mt-0.5">Firma verileriniz ve genel istatistikler</p>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right hidden md:block">
                    <div class="text-sm font-black text-slate-800">{{ $user->company_name ?? 'Kurumsal Firma' }}</div>
                    <div class="text-xs text-slate-500 font-medium">Yönetici: {{ $user->name }}</div>
                </div>
                <div class="h-10 w-10 rounded-full border-2 border-white shadow-md overflow-hidden bg-blue-100 flex items-center justify-center">
                    <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=2563eb&color=fff&bold=true" class="w-full h-full object-cover">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8 relative">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl font-bold text-sm shadow-sm mb-6 flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-500 text-lg"></i> {{ session('success') }}
                </div>
            @endif

            <div id="tab-ozet" class="tab-content">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    
                    <button onclick="switchTab('ilanlar', document.getElementById('btn-ilanlar'))" class="text-left w-full bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md hover:border-blue-200 active:scale-95 transition-all">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <i class="fas fa-car-side"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-800">{{ $activeListingsCount }}</div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Yayındaki İlanlar</div>
                        <i class="fas fa-arrow-right absolute right-5 bottom-6 text-slate-200 group-hover:text-blue-500 transition-colors"></i>
                    </button>

                    <button onclick="switchTab('satilanlar', document.getElementById('btn-satilanlar'))" class="text-left w-full bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md hover:border-emerald-200 active:scale-95 transition-all">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-800">{{ $soldListingsCount }}</div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Satılan Araçlar</div>
                        <i class="fas fa-arrow-right absolute right-5 bottom-6 text-slate-200 group-hover:text-emerald-500 transition-colors"></i>
                    </button>

                    <button onclick="switchTab('personeller', document.getElementById('btn-personeller'))" class="text-left w-full bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md hover:border-purple-200 active:scale-95 transition-all">
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition-all">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-800">{{ $employeeCount }}</div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Aktif Danışmanlar</div>
                        <i class="fas fa-arrow-right absolute right-5 bottom-6 text-slate-200 group-hover:text-purple-500 transition-colors"></i>
                    </button>

                    <button onclick="switchTab('mesajlar', document.getElementById('btn-mesajlar'))" class="text-left w-full bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md hover:border-red-200 active:scale-95 transition-all">
                        <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 group-hover:bg-red-600 group-hover:text-white transition-all">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-800">{{ $unreadMessagesCount }}</div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">Bekleyen Mesajlar</div>
                        <i class="fas fa-arrow-right absolute right-5 bottom-6 text-slate-200 group-hover:text-red-500 transition-colors"></i>
                    </button>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 text-sm">Son Eklenen İlanlar (Ekip)</h3>
                        <button onclick="switchTab('ilanlar', document.getElementById('btn-ilanlar'))" class="text-xs font-bold text-blue-600 hover:text-blue-800">Tümünü Gör &rarr;</button>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($listings->take(3) as $listing)
                        <div class="border border-slate-100 rounded-xl p-4 flex items-center gap-4 hover:bg-slate-50 transition cursor-pointer">
                            <img src="{{ $listing->image ? asset('storage/'.$listing->image) : 'https://via.placeholder.com/100' }}" class="w-16 h-16 rounded-lg object-cover shadow-sm">
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-slate-800 text-sm truncate" title="{{ $listing->title }}">{{ $listing->title }}</div>
                                <div class="font-black text-emerald-600 text-xs mt-1">{{ number_format($listing->price, 0, ',', '.') }} TL</div>
                                <div class="text-[10px] font-bold text-slate-400 mt-1"><i class="fas fa-user-tie mr-1"></i> {{ $listing->user->name }}</div>
                            </div>
                        </div>
                        @endforeach
                        @if($listings->isEmpty())
                        <div class="col-span-3 text-center py-6 text-slate-400 text-sm font-medium">Henüz sisteme ilan girilmemiş.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div id="tab-ilanlar" class="tab-content hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h2 class="font-bold text-slate-800 text-sm">Tüm Portföy</h2>
                        <a href="{{ route('listings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition">
                            <i class="fas fa-plus mr-1"></i> Yeni İlan Ekle
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500">
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider">İlan Detayı</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider">Fiyat</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-center">Danışman</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-center">Durum</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-right">İşlem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($listings as $listing)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4 flex gap-4 items-center">
                                        <div class="w-14 h-14 rounded-lg overflow-hidden border border-slate-200 shadow-sm flex-shrink-0">
                                            <img src="{{ $listing->image ? asset('storage/'.$listing->image) : 'https://via.placeholder.com/100' }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 w-64 truncate" title="{{ $listing->title }}">{{ $listing->title }}</div>
                                            <div class="text-xs text-slate-500 mt-1"><i class="fas fa-map-marker-alt text-slate-400 mr-1"></i> {{ $listing->location }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg">{{ number_format($listing->price, 0, ',', '.') }} ₺</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex items-center gap-2 border border-slate-200 px-3 py-1.5 rounded-full bg-white">
                                            <img src="https://ui-avatars.com/api/?name={{ $listing->user->name }}&background=f1f5f9&color=475569" class="w-5 h-5 rounded-full">
                                            <span class="text-xs font-bold text-slate-600">{{ $listing->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($listing->status == 'active') 
                                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm"><i class="fas fa-circle text-[8px] mr-1"></i> Yayında</span>
                                        @elseif($listing->status == 'sold') 
                                            <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm"><i class="fas fa-check text-[8px] mr-1"></i> Satıldı</span>
                                        @else 
                                            <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm"><i class="fas fa-clock text-[8px] mr-1"></i> Onayda</span> 
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/?user_id={{ $listing->user_id }}" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-800 flex items-center justify-center transition" title="İlanı Gör">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('listings.edit', $listing->id) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition" title="Düzenle">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-satilanlar" class="tab-content hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-emerald-50/30 flex justify-between items-center">
                        <div>
                            <h2 class="font-bold text-emerald-800 text-sm">Satılan İlanlar Geçmişi</h2>
                            <p class="text-xs text-emerald-600/70 mt-0.5">Ekibinizin başarıyla satışını gerçekleştirdiği tüm araçlar.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500">
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider">İlan Detayı</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider">Satış Fiyatı</th>
                                    <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-center">Satışı Yapan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($listings->where('status', 'sold') as $soldListing)
                                <tr class="hover:bg-slate-50 transition opacity-80 hover:opacity-100">
                                    <td class="px-6 py-4 flex gap-4 items-center">
                                        <div class="w-14 h-14 rounded-lg overflow-hidden border border-slate-200 shadow-sm flex-shrink-0 relative">
                                            <img src="{{ $soldListing->image ? asset('storage/'.$soldListing->image) : 'https://via.placeholder.com/100' }}" class="w-full h-full object-cover grayscale">
                                            <div class="absolute inset-0 bg-emerald-500/20 flex items-center justify-center">
                                                <i class="fas fa-check text-white text-xl drop-shadow-md"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 w-64 truncate line-through" title="{{ $soldListing->title }}">{{ $soldListing->title }}</div>
                                            <div class="text-xs text-slate-500 mt-1"><i class="fas fa-map-marker-alt text-slate-400 mr-1"></i> {{ $soldListing->location }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-black text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg">{{ number_format($soldListing->price, 0, ',', '.') }} ₺</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex items-center gap-2 border border-slate-200 px-3 py-1.5 rounded-full bg-white">
                                            <img src="https://ui-avatars.com/api/?name={{ $soldListing->user->name }}&background=f1f5f9&color=475569" class="w-5 h-5 rounded-full">
                                            <span class="text-xs font-bold text-slate-600">{{ $soldListing->user->name }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-slate-400">
                                        <i class="fas fa-check-circle text-4xl mb-3 text-slate-200"></i>
                                        <p class="font-bold">Henüz satılan bir aracınız bulunmuyor.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-personeller" class="tab-content hidden">
                <div class="flex flex-col lg:flex-row gap-8 items-start">
                    
                    <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="bg-slate-50/50 px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                            <h2 class="font-bold text-slate-800 text-sm">Kayıtlı Danışmanlar ({{ $employees->count() }})</h2>
                        </div>
                        <div class="p-0">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500">
                                        <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider">Danışman</th>
                                        <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-center">Portföy</th>
                                        <th class="px-6 py-4 font-bold text-[11px] uppercase tracking-wider text-right">Yetki Yönetimi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($employees as $employee)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 flex gap-4 items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ $employee->name }}&background=e2e8f0&color=334155&bold=true" class="w-10 h-10 rounded-full border border-slate-200 shadow-sm">
                                            <div>
                                                <div class="font-bold text-slate-800">{{ $employee->name }}</div>
                                                <div class="text-[11px] text-slate-500 mt-0.5"><i class="fas fa-envelope text-slate-400 mr-1"></i> {{ $employee->email }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md mb-1">{{ $employee->active_count }} Yayında</span>
                                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-md">{{ $employee->sold_count }} Satış</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <form action="{{ route('corporate.employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Bu personelin sisteme giriş yetkisini iptal ediyorsunuz. İlanları silinmeyecek ama artık yönetemeyecek. Onaylıyor musunuz?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="border border-red-200 text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2 ml-auto">
                                                    <i class="fas fa-ban"></i> Yetkiyi Al
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-12 text-center">
                                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400 text-2xl"><i class="fas fa-user-slash"></i></div>
                                            <div class="text-slate-500 font-bold">Henüz hiç danışman eklemediniz.</div>
                                            <div class="text-xs text-slate-400 mt-1">Firmanız adına ilan girmeleri için yandaki formu kullanın.</div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="w-full lg:w-1/3 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-0">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2 class="text-slate-800 font-black text-lg mb-1">Yeni Danışman Ekle</h2>
                        <p class="text-xs text-slate-500 mb-6 line-height-relaxed">Ekibinizdeki çalışma arkadaşlarınızı sisteme dahil edin.</p>
                        
                        <form action="{{ route('corporate.employees.store') }}" method="POST" class="flex flex-col gap-5">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Ad Soyad</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-4 top-3 text-slate-400"></i>
                                    <input type="text" name="name" required class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition" placeholder="Ahmet Yılmaz">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">E-Posta Adresi</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-4 top-3 text-slate-400"></i>
                                    <input type="email" name="email" required class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition" placeholder="ahmet@sirketiniz.com">
                                </div>
                                @error('email') <span class="text-[10px] text-red-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Geçici Şifre</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-3 text-slate-400"></i>
                                    <input type="password" name="password" required minlength="6" class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition" placeholder="••••••••">
                                </div>
                            </div>
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-slate-200 transition mt-2 flex justify-center items-center gap-2">
                                <i class="fas fa-check"></i> Danışmanı Kaydet
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            <div id="tab-mesajlar" class="tab-content hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden min-h-[500px]">
                    <div class="bg-slate-50/50 px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                        <div>
                            <h2 class="font-bold text-slate-800 text-sm">Tüm Ekip Mesajları</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Personellerinize gelen müşteri mesajlarını buradan denetleyebilirsiniz.</p>
                        </div>
                    </div>
                    
                    <div class="p-4 grid grid-cols-1 gap-3">
                        @forelse($conversations as $conv)
                            @php
                                $customer = in_array($conv->sender_id, $teamIds) ? $conv->receiver : $conv->sender;
                                $advisor = in_array($conv->sender_id, $teamIds) ? $conv->sender : $conv->receiver;
                                $lastMsg = $conv->messages->first();
                                $isUnread = $lastMsg && !in_array($lastMsg->user_id, $teamIds) && !$lastMsg->is_read;
                            @endphp
                            
                            <a href="{{ route('chat.show', $conv->id) }}" class="block border {{ $isUnread ? 'border-blue-300 bg-blue-50/30' : 'border-slate-100 bg-white' }} rounded-xl p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:shadow-md transition group cursor-pointer">
                                
                                <div class="flex items-center gap-4 flex-1 min-w-0">
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $conv->listing->image ? asset('storage/'.$conv->listing->image) : 'https://via.placeholder.com/100' }}" class="w-14 h-14 rounded-lg object-cover shadow-sm">
                                        @if($isUnread)
                                        <span class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-red-500 border-2 border-white rounded-full"></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-bold text-slate-800 text-sm truncate">{{ $customer->name ?? 'Ziyaretçi' }}</span>
                                            <span class="text-[10px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded truncate max-w-[150px]">İlan: {{ $conv->listing->title }}</span>
                                        </div>
                                        <div class="text-xs {{ $isUnread ? 'text-slate-800 font-bold' : 'text-slate-500' }} truncate pr-4">
                                            {{ $lastMsg ? $lastMsg->body : 'Mesaj yok...' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 md:w-auto w-full justify-between md:justify-end border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 mt-2 md:mt-0">
                                    <div class="flex flex-col items-end">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-0.5">İlgilenen Danışman</span>
                                        <div class="flex items-center gap-1.5">
                                            <img src="https://ui-avatars.com/api/?name={{ $advisor->name }}&background=f1f5f9&color=475569" class="w-4 h-4 rounded-full">
                                            <span class="text-xs font-bold text-slate-700">{{ $advisor->name }}</span>
                                        </div>
                                    </div>
                                    <span class="bg-white border border-slate-200 text-slate-700 group-hover:bg-blue-50 group-hover:text-blue-600 group-hover:border-blue-200 px-4 py-2 rounded-lg text-xs font-bold transition shadow-sm whitespace-nowrap">
                                        Sohbete Git &rarr;
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="py-20 text-center flex flex-col items-center justify-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 text-3xl mb-4">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                <h3 class="text-slate-700 font-bold">Mesaj Havuzu Boş</h3>
                                <p class="text-sm text-slate-400 mt-1">Ekibinize veya ilanlarınıza henüz mesaj gelmedi.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        function switchTab(tabId, element) {
            document.querySelectorAll('.tab-content').forEach(tab => { tab.classList.add('hidden'); });
            document.getElementById('tab-' + tabId).classList.remove('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600/10', 'text-blue-400', 'border-blue-500/20', 'shadow-sm');
                btn.classList.add('hover:bg-slate-800', 'hover:text-white', 'text-slate-400', 'border-transparent');
            });

            if(element) {
                element.classList.remove('hover:bg-slate-800', 'hover:text-white', 'text-slate-400', 'border-transparent');
                element.classList.add('bg-blue-600/10', 'text-blue-400', 'border-blue-500/20', 'shadow-sm');
            }

            const titles = {
                'ozet': { title: 'Sistem Özeti', sub: 'Firma verileriniz ve genel istatistikler' },
                'ilanlar': { title: 'İlan Yönetimi', sub: 'Tüm ekibin ilan portföyünü yönetin' },
                'satilanlar': { title: 'Satılan İlanlar', sub: 'Ekibinizin başarıyla satışını gerçekleştirdiği tüm araçlar' },
                'personeller': { title: 'Danışman Yönetimi', sub: 'Ekip üyelerini ekleyin veya yetkilerini alın' },
                'mesajlar': { title: 'Mesaj Havuzu', sub: 'Müşterilerle yapılan tüm görüşmeler' }
            };
            document.getElementById('header-title').innerText = titles[tabId].title;
            document.getElementById('header-subtitle').innerText = titles[tabId].sub;
        }
    </script>
</body>
</html>