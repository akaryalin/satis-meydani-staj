<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Bilgilerim - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .tab-btn.active { border-bottom: 3px solid #3B5999; color: #1d2a5b; font-weight: bold; background-color: #f8fafc; }
    </style>
</head>

<body class="bg-[#edf0f5] font-sans pb-10" data-user-id="{{ Auth::id() ?? '' }}">

    @include('navbar')

    @php
        $unreadMessages = 0;
        if(Auth::check()) {
            $unreadMessages = \App\Models\Message::where('is_read', false)
                ->where('user_id', '!=', Auth::id())
                ->whereHas('conversation', function($query) {
                    $query->where('sender_id', Auth::id())
                          ->orWhere('receiver_id', Auth::id());
                })->count();
        }
    @endphp

    <div class="max-w-6xl mx-auto mt-8 flex gap-6">
        
        {{-- STANDART SOL MENÜ (Tüm sayfalarda aynı) --}}
        <div class="w-1/4">
            <div class="bg-white border border-[#d8dfea] rounded shadow-sm">
                <div class="bg-[#f7f9fc] px-4 py-3 border-b font-bold text-[#1d2a5b]">Bana Özel</div>
                <ul class="text-sm">
                    <li><a href="{{ route('listings.my') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Yayındaki İlanlarım</a></li>
                    <li><a href="{{ route('listings.inactive') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Yayından Kalkanlar</a></li>
                    <li><a href="{{ route('favorites.index') }}" class="block px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">Favori İlanlarım</a></li>
                    
                    <li>
                        <a href="{{ route('chat.index') }}" class="flex justify-between items-center px-4 py-3 border-b text-gray-700 hover:bg-gray-50 transition">
                            <span>Mesajlarım</span>
                            <span id="sidebar-mesaj-sayaci" class="{{ $unreadMessages > 0 ? '' : 'hidden' }} bg-red-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">
                                {{ $unreadMessages }}
                            </span>
                        </a>
                    </li>
                    
                    <li><a href="{{ route('profile') }}" class="block px-4 py-3 border-b text-[#3B5999] font-bold bg-blue-50 border-l-4 border-[#3B5999] transition">Profil Bilgilerim</a></li>

                    @if(Auth::user()->isCorporate())
                        <li>
                            <a href="{{ route('corporate.dashboard') }}" class="block px-4 py-3 text-orange-600 font-bold hover:bg-orange-50 transition flex items-center gap-2">
                                <i class="fas fa-store"></i> Mağaza Yönetim Paneli
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- SAĞ İÇERİK (Dinamik Ayar Merkezi) --}}
        <div class="w-3/4 bg-white border border-[#d8dfea] rounded shadow-sm">
            
            {{-- SEKME (TAB) BUTONLARI --}}
            <div class="flex border-b border-gray-200">
                <button onclick="switchTab('info')" id="btn-info" class="tab-btn active flex-1 py-4 text-center text-gray-600 font-semibold hover:bg-gray-50 transition focus:outline-none">
                    <i class="fas fa-user-edit mr-2"></i> Kişisel Bilgiler
                </button>
                <button onclick="switchTab('security')" id="btn-security" class="tab-btn flex-1 py-4 text-center text-gray-600 font-semibold hover:bg-gray-50 transition focus:outline-none border-l border-r border-gray-200">
                    <i class="fas fa-shield-alt mr-2"></i> Güvenlik Ayarları
                </button>
                <button onclick="switchTab('privacy')" id="btn-privacy" class="tab-btn flex-1 py-4 text-center text-gray-600 font-semibold hover:bg-gray-50 transition focus:outline-none">
                    <i class="fas fa-user-shield mr-2"></i> Gizlilik & KVKK
                </button>
            </div>

            <div class="p-6">
                {{-- GENEL BİLDİRİMLER --}}
                @if(($user->account_type ?? '') === 'corporate' && ($user->subscription_status ?? '') !== 'active')
                <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-6 rounded shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="text-orange-800 font-bold text-sm">📢 Kurumsal Mağaza Talebiniz Alındı</h3>
                        <p class="text-orange-700 text-xs mt-1">Bilgileriniz başarıyla kaydedildi. Mağazanızı aktifleştirip ilan yayınlamaya başlamak için lütfen paket seçimi yapın.</p>
                    </div>
                    <a href="{{ route('packages.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold py-2 px-4 rounded transition shrink-0 ml-4 shadow-sm">
                        Abonelik Seçeneklerini Gör
                    </a>
                </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6 font-bold text-sm flex items-center gap-2 shadow-sm">
                        <i class="fas fa-info-circle"></i> {{ session('info') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 font-bold text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 font-bold text-sm">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- 1. SEKME: KİŞİSEL BİLGİLER --}}
                <div id="tab-info" class="tab-content active">
                    <h2 class="text-xl font-bold text-[#1d2a5b] mb-4 border-b pb-2">Hesap Bilgilerinizi Güncelleyin</h2>
                    
                    <form action="{{ route('profile.update') }}" method="POST" class="max-w-xl">
                        @csrf
                        
                        <div class="mb-5 p-4 {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gradient-to-r from-yellow-50 to-white border-yellow-300' : 'bg-blue-50/50 border-blue-100' }} border rounded shadow-sm relative overflow-hidden">
                            @if(($user->subscription_status ?? '') === 'active')
                                <div class="absolute top-0 right-0 bg-yellow-400 text-yellow-900 text-[10px] font-black px-3 py-1 rounded-bl-lg flex items-center gap-1 shadow-sm">
                                    👑 AKTİF MAĞAZA
                                </div>
                                <div class="mb-3 mt-1">
                                    <label class="block text-sm font-bold text-yellow-800 mb-1">Hesap Statüsü</label>
                                    <div class="text-[13px] text-yellow-900 font-semibold bg-yellow-100/50 p-2 rounded border border-yellow-200">
                                        Kurumsal Mağaza Ayrıcalıklarından Faydalanıyorsunuz
                                    </div>
                                </div>
                                <input type="hidden" name="account_type" value="corporate">
                            @else
                                <label class="block text-sm font-bold text-[#1d2a5b] mb-2">Hesap Türü</label>
                                <select id="account_type" name="account_type" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] bg-white font-semibold text-gray-700 cursor-pointer shadow-sm transition-all hover:border-[#3b5998]">
                                    <option value="individual" {{ ($user->account_type ?? 'individual') == 'individual' ? 'selected' : '' }}>👤 Bireysel Hesap (Standart)</option>
                                    <option value="corporate" {{ ($user->account_type ?? '') == 'corporate' ? 'selected' : '' }}>🏢 Kurumsal Mağaza Başvurusu</option>
                                </select>
                            @endif
                        </div>

                        <div id="corporate_fields" class="overflow-hidden transition-all duration-500 ease-in-out {{ ($user->account_type ?? '') == 'corporate' || ($user->subscription_status ?? '') == 'active' ? 'max-h-[500px] opacity-100 mb-6' : 'max-h-0 opacity-0 m-0' }}">
                            <div class="p-4 border border-gray-200 bg-gray-50 rounded shadow-inner relative flex flex-col gap-3">
                                
                                @if(($user->subscription_status ?? '') === 'active')
                                    <div class="absolute -top-3 left-4 bg-gray-200 text-gray-600 text-[10px] font-bold px-2 py-0.5 rounded border border-gray-300">
                                        🔒 Resmi Mağaza Bilgileri
                                    </div>
                                @else
                                    <h3 class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Kurumsal Mağaza Yasal Bilgileri</h3>
                                @endif

                                <div class="{{ ($user->subscription_status ?? '') === 'active' ? 'mt-2' : '' }}">
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Firma / Mağaza Ticari Adı</label>
                                    <input type="text" name="company_name" value="{{ $user->company_name ?? '' }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gray-100 cursor-not-allowed' : '' }}" placeholder="Örn: Yılmazlar Otomotiv Ltd. Şti." {{ ($user->subscription_status ?? '') === 'active' ? 'readonly' : '' }}>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Vergi Dairesi</label>
                                        <input type="text" name="tax_office" value="{{ $user->tax_office ?? '' }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gray-100 cursor-not-allowed' : '' }}" placeholder="Örn: Akhisar VD." {{ ($user->subscription_status ?? '') === 'active' ? 'readonly' : '' }}>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Vergi / TC No</label>
                                        <input type="text" name="tax_number" value="{{ $user->tax_number ?? '' }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gray-100 cursor-not-allowed' : '' }}" placeholder="Fatura için zorunlu" {{ ($user->subscription_status ?? '') === 'active' ? 'readonly' : '' }}>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">Şirket Türü</label>
                                        <select name="company_type" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gray-100 cursor-not-allowed' : 'bg-white' }}" {{ ($user->subscription_status ?? '') === 'active' ? 'disabled' : '' }}>
                                            <option value="limited" {{ ($user->company_type ?? '') == 'limited' ? 'selected' : '' }}>Limited Şirket</option>
                                            <option value="anonim" {{ ($user->company_type ?? '') == 'anonim' ? 'selected' : '' }}>Anonim Şirket</option>
                                            <option value="sahis" {{ ($user->company_type ?? 'sahis') == 'sahis' ? 'selected' : '' }}>Şahıs Şirketi</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">İş Telefonu</label>
                                        <input type="text" name="company_phone" value="{{ $user->company_phone ?? '' }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998] {{ ($user->subscription_status ?? '') === 'active' ? 'bg-gray-100 cursor-not-allowed' : '' }}" placeholder="Örn: 0236XXXXXXX" {{ ($user->subscription_status ?? '') === 'active' ? 'readonly' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 mt-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Adınız Soyadınız</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998]" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-1">E-Posta Adresiniz</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998]" required>
                            <div class="text-[11px] text-gray-500 mt-1"><i class="fas fa-info-circle"></i> E-postanızı değiştirirseniz yeniden doğrulama yapmanız gerekebilir.</div>
                        </div>

                        <button type="submit" class="bg-[#3B5999] text-white font-bold py-2 px-6 rounded hover:bg-[#2d4373] transition shadow-md w-full sm:w-auto">
                            <i class="fas fa-save mr-2"></i> Bilgilerimi Kaydet
                        </button>
                    </form>

                    @if(($user->subscription_status ?? '') === 'active')
                    <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <h4 class="text-sm font-bold text-gray-800">Abonelik Bitiş Tarihi:</h4>
                            <p class="text-xs text-gray-500">{{ $user->subscription_ends_at ? \Carbon\Carbon::parse($user->subscription_ends_at)->format('d.m.Y') : 'Belirtilmedi' }}</p>
                        </div>
                        
                        <form action="{{ route('subscription.cancel') }}" method="POST" onsubmit="return confirm('Kurumsal mağazanızı kapatmak istediğinize emin misiniz? Sınırsız ilan ve vitrin haklarınızı kaybedeceksiniz.');">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold bg-red-50 hover:bg-red-100 px-4 py-2 rounded transition flex items-center gap-2 border border-red-200">
                                <i class="fas fa-store-slash"></i> Mağazayı Kapat
                            </button>
                        </form>
                    </div>
                    @endif
                </div>


                {{-- 2. SEKME: GÜVENLİK AYARLARI --}}
                <div id="tab-security" class="tab-content">
                    <h2 class="text-xl font-bold text-[#1d2a5b] mb-4 border-b pb-2">Şifre Değiştirme</h2>
                    <p class="text-sm text-gray-600 mb-6">Hesabınızın güvenliği için yeni şifreniz belirlenen kriterlere uymalıdır.</p>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="max-w-md">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Mevcut Şifreniz</label>
                            <input type="password" name="current_password" required class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998]">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Yeni Şifre</label>
                            <input type="password" id="new_password" name="new_password" required class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998]">
                            
                            {{-- Canlı Şifre Denetim Uyarıları --}}
                            <div class="text-[11px] text-gray-500 mt-2 space-y-1 bg-gray-50 p-2 rounded border border-gray-100">
                                <p id="rule-length" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az 8 karakter</p>
                                <p id="rule-mixed" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Büyük ve küçük harf</p>
                                <p id="rule-number" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az bir rakam</p>
                                <p id="rule-symbol" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Özel sembol (!, @, * vb.)</p>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Yeni Şifre (Tekrar)</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" required class="w-full border border-gray-300 p-2 rounded outline-none focus:border-[#3b5998]">
                            <p id="rule-match" class="text-[11px] mt-1 transition-colors duration-200 hidden"><i class="fas fa-check text-green-500 w-4"></i> Şifreler eşleşiyor</p>
                        </div>

                        <button type="submit" id="submitPassBtn" class="bg-[#1d2a5b] text-white font-bold py-2 px-6 rounded hover:bg-[#151f43] transition shadow-md opacity-50 cursor-not-allowed" disabled>
                            <i class="fas fa-key mr-2"></i> Şifremi Güncelle
                        </button>
                    </form>
                </div>


                {{-- 3. SEKME: GİZLİLİK & KVKK --}}
                <div id="tab-privacy" class="tab-content">
                    <h2 class="text-xl font-bold text-[#1d2a5b] mb-4 border-b pb-2">Veri Yönetimi ve Hesap Silme</h2>
                    <p class="text-sm text-gray-600 mb-6">KVKK (Kişisel Verilerin Korunması Kanunu) gereğince hesabınız üzerindeki tüm haklar size aittir. Aşağıdaki seçenekleri kullanarak hesabınızı dondurabilir veya tamamen silebilirsiniz.</p>

                    <div class="grid md:grid-cols-2 gap-6">
                        
                        {{-- Hesabı Dondur Kartı --}}
                        <div class="border border-blue-200 bg-blue-50/30 rounded-lg p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-full"><i class="fas fa-pause"></i></div>
                                <h3 class="font-bold text-blue-900">Hesabımı Dondur</h3>
                            </div>
                            <p class="text-xs text-gray-600 mb-4 h-12">Hesabınız dondurulur, tüm aktif ilanlarınız yayından kaldırılır. Tekrar giriş yaptığınızda hesabınız otomatik olarak açılır.</p>
                            <form action="{{ route('profile.freeze') }}" method="POST" onsubmit="return confirm('Hesabınızı dondurmak istediğinize emin misiniz?');">
                                @csrf
                                <button type="submit" class="w-full bg-white border border-blue-400 text-blue-600 font-bold py-2 rounded hover:bg-blue-50 transition">
                                    Hesabımı Dondur
                                </button>
                            </form>
                        </div>

                        {{-- Hesabı Kalıcı Sil Kartı --}}
                        <div class="border border-red-200 bg-red-50/30 rounded-lg p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="bg-red-100 text-red-600 p-2 rounded-full"><i class="fas fa-trash-alt"></i></div>
                                <h3 class="font-bold text-red-900">Hesabımı Kalıcı Olarak Sil</h3>
                            </div>
                            <p class="text-xs text-gray-600 mb-4 h-12">İlanlarınız, resimleriniz, mesajlarınız ve profil verileriniz veritabanından geri döndürülemez şekilde kalıcı olarak silinir.</p>
                            
                            {{-- Modal Tetikleyici Buton --}}
                            <button onclick="openDeleteModal()" class="w-full bg-red-500 text-white font-bold py-2 rounded hover:bg-red-600 transition shadow-sm">
                                Hesabımı Kalıcı Sil
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- HESAP SİLME MODALI (Gizli Pop-up) --}}
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-lg shadow-2xl w-[400px] overflow-hidden">
            <div class="bg-red-600 px-4 py-3 flex justify-between items-center">
                <h3 class="text-white font-bold"><i class="fas fa-exclamation-triangle mr-2"></i> Tehlikeli İşlem</h3>
                <button onclick="closeDeleteModal()" class="text-red-200 hover:text-white"><i class="fas fa-times text-xl"></i></button>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-700 mb-4">Bu işlemi geri alamazsınız. Tüm verileriniz kalıcı olarak silinecektir. Lütfen işlemi onaylamak için şifrenizi girin.</p>
                <form action="{{ route('profile.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="password" name="password" placeholder="Şifrenizi Girin" required class="w-full border border-gray-300 p-2 rounded outline-none focus:border-red-500 mb-4">
                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-200 text-gray-800 font-bold py-2 rounded hover:bg-gray-300 transition">İptal Et</button>
                        <button type="submit" class="flex-1 bg-red-600 text-white font-bold py-2 rounded hover:bg-red-700 transition shadow-md">Sil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- KÜRESEL SCRİPTLER (Tab Değiştirici, Canlı Şifre Denetimi, Modal) --}}
    <script>
        // 1. Sekme (Tab) Değiştirme Mantığı
        function switchTab(tabId) {
            // Tüm içerikleri gizle
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            // Tüm butonların aktif tasarımını kaldır
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            // Seçileni aktif et
            document.getElementById('tab-' + tabId).classList.add('active');
            document.getElementById('btn-' + tabId).classList.add('active');
        }

        // 2. Kurumsal Form Göster/Gizle Mantığı
        const accountTypeSelect = document.getElementById('account_type');
        const corporateFields = document.getElementById('corporate_fields');

        if(accountTypeSelect && corporateFields) {
            accountTypeSelect.addEventListener('change', function() {
                if(this.value === 'corporate') {
                    corporateFields.classList.remove('max-h-0', 'opacity-0', 'm-0');
                    corporateFields.classList.add('max-h-[500px]', 'opacity-100', 'mb-6');
                } else {
                    corporateFields.classList.add('max-h-0', 'opacity-0', 'm-0');
                    corporateFields.classList.remove('max-h-[500px]', 'opacity-100', 'mb-6');
                }
            });
        }

        // 3. Canlı Şifre Denetim Mantığı (Sadece 2. Sekmedeyken çalışır)
        const newPassInput = document.getElementById('new_password');
        const confPassInput = document.getElementById('new_password_confirmation');
        const submitPassBtn = document.getElementById('submitPassBtn');
        const matchText = document.getElementById('rule-match');

        const rules = {
            length: { element: document.getElementById('rule-length'), regex: /.{8,}/ },
            mixed: { element: document.getElementById('rule-mixed'), regex: /(?=.*[a-z])(?=.*[A-Z])/ },
            number: { element: document.getElementById('rule-number'), regex: /(?=.*\d)/ },
            symbol: { element: document.getElementById('rule-symbol'), regex: /(?=.*[@$!%*?&.])/ }
        };

        function checkPasswordRules() {
            if (!newPassInput) return; // Öğeler yoksa patlamasın
            
            const pass = newPassInput.value;
            let allPassed = true;

            for (const [key, rule] of Object.entries(rules)) {
                const icon = rule.element.querySelector('i');
                if (rule.regex.test(pass)) {
                    icon.className = 'fas fa-check text-green-500 w-4';
                    rule.element.classList.add('text-green-700');
                    rule.element.classList.remove('text-gray-500');
                } else {
                    icon.className = 'fas fa-times text-red-500 w-4';
                    rule.element.classList.add('text-gray-500');
                    rule.element.classList.remove('text-green-700');
                    allPassed = false;
                }
            }

            const confirmPass = confPassInput.value;
            let passwordsMatch = false;
            
            if (confirmPass.length > 0) {
                matchText.classList.remove('hidden');
                const matchIcon = matchText.querySelector('i');
                if (pass === confirmPass) {
                    matchIcon.className = 'fas fa-check text-green-500 w-4';
                    matchText.className = 'text-[11px] mt-1 transition-colors duration-200 text-green-700';
                    matchText.innerHTML = '<i class="fas fa-check text-green-500 w-4"></i> Şifreler eşleşiyor';
                    passwordsMatch = true;
                } else {
                    matchIcon.className = 'fas fa-times text-red-500 w-4';
                    matchText.className = 'text-[11px] mt-1 transition-colors duration-200 text-red-500';
                    matchText.innerHTML = '<i class="fas fa-times text-red-500 w-4"></i> Şifreler eşleşmiyor';
                    passwordsMatch = false;
                }
            } else {
                matchText.classList.add('hidden');
            }

            if (allPassed && passwordsMatch && pass.length > 0) {
                submitPassBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitPassBtn.removeAttribute('disabled');
            } else {
                submitPassBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitPassBtn.setAttribute('disabled', 'disabled');
            }
        }

        if(newPassInput) newPassInput.addEventListener('input', checkPasswordRules);
        if(confPassInput) confPassInput.addEventListener('input', checkPasswordRules);

        // 4. Hesap Silme Modal Kontrolleri
        const deleteModal = document.getElementById('deleteModal');
        
        function openDeleteModal() {
            deleteModal.classList.remove('hidden');
        }
        
        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
        }

        // 5. Echo Bildirim Radarı
        document.addEventListener("DOMContentLoaded", function() {
            const userId = document.body.getAttribute('data-user-id');
            if (userId && userId !== "") {
                let echoCheckInterval = setInterval(function() {
                    if (typeof window.Echo !== 'undefined') {
                        clearInterval(echoCheckInterval); 
                        window.Echo.private('user.' + userId)
                            .listen('MessageSent', (e) => {
                                const sideSayac = document.getElementById('sidebar-mesaj-sayaci');
                                if (sideSayac) {
                                    sideSayac.classList.remove('hidden'); 
                                    sideSayac.innerText = (parseInt(sideSayac.innerText) || 0) + 1; 
                                }
                            });
                    }
                }, 200); 
            }
        });
    </script>
</body>
</html>