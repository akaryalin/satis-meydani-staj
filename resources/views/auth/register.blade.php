<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; background-color: #edf0f5; }
        /* Şifre göster/gizle ikonu için tıklanabilirlik ayarı */
        .cursor-pointer { cursor: pointer; }
    </style>
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="flex flex-col min-h-screen">

    {{-- ÜST BAR --}}
    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
    </div>

    {{-- KAYIT FORMU ALANI --}}
    <div class="flex-grow flex items-center justify-center mt-[-60px] py-10">
        <div class="bg-white p-8 rounded-lg shadow-md w-[400px] border border-[#d8dfea]">
            <h2 class="text-2xl font-bold text-[#1d2a5b] mb-6 text-center border-b pb-3">Hemen Ücretsiz Kayıt Ol</h2>

            {{-- Hata Mesajları --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative mb-5 text-sm shadow-sm">
                    <ul class="list-none space-y-1">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Ad Soyad</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">E-posta Adresi</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999]">
                </div>

                <div class="mb-4 relative">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Şifre</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999] pr-10">
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 cursor-pointer" onclick="togglePassword('password', 'eyeIcon1')">
                            <i id="eyeIcon1" class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    {{-- 🚀 CANLI DENETLENEN ŞİFRE KRİTERLERİ --}}
                    <div class="text-[11px] text-gray-500 mt-2 space-y-1 bg-gray-50 p-3 rounded border border-gray-100 shadow-inner">
                        <p class="font-bold text-gray-600 mb-2">Şifre Güvenlik Kriterleri:</p>
                        <p id="rule-length" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az 8 karakter</p>
                        <p id="rule-mixed" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Büyük ve küçük harf</p>
                        <p id="rule-number" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az bir rakam</p>
                        <p id="rule-symbol" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Özel sembol (!, @, * vs.)</p>
                    </div>
                </div>

                <div class="mb-6 relative">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Şifre (Tekrar)</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999] pr-10">
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 cursor-pointer" onclick="togglePassword('password_confirmation', 'eyeIcon2')">
                            <i id="eyeIcon2" class="fas fa-eye"></i>
                        </span>
                    </div>
                     <p id="rule-match" class="text-[11px] mt-1 transition-colors duration-200 hidden"><i class="fas fa-check text-green-500 w-4"></i> Şifreler eşleşiyor</p>
                </div>

                <div class="mb-6 flex justify-center">
                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                </div>

                <button type="submit" id="submitBtn" class="bg-[#ffe838] text-black font-bold py-3 px-4 rounded border border-[#dcb808] hover:bg-[#ffd600] w-full text-lg mb-4 transition shadow-sm opacity-50 cursor-not-allowed" disabled>
                    Kayıt Ol
                </button>

                <div class="text-center text-sm text-gray-600">
                    Zaten üye misin? <a href="/" class="text-[#3B5999] font-bold hover:underline">Ana sayfadan giriş yap</a>
                </div>
            </form>
        </div>
    </div>

    {{-- 🚀 CANLI ŞİFRE DENETİM MOTORU VE GÖZ İKONU SCRİPTİ --}}
    <script>
        // Şifre Göster/Gizle Fonksiyonu
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        // Canlı Şifre Denetimi
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const submitBtn = document.getElementById('submitBtn');
        const matchText = document.getElementById('rule-match');

        const rules = {
            length: { element: document.getElementById('rule-length'), regex: /.{8,}/ },
            mixed: { element: document.getElementById('rule-mixed'), regex: /(?=.*[a-z])(?=.*[A-Z])/ },
            number: { element: document.getElementById('rule-number'), regex: /(?=.*\d)/ },
            symbol: { element: document.getElementById('rule-symbol'), regex: /(?=.*[@$!%*?&.])/ }
        };

        function checkRules() {
            const pass = passwordInput.value;
            let allPassed = true;

            // Her bir kuralı test et ve ikonları güncelle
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

            // Şifreler eşleşiyor mu kontrolü
            const confirmPass = confirmInput.value;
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

            // Tüm kurallar ve eşleşme sağlandıysa butonu aktif et
            if (allPassed && passwordsMatch && pass.length > 0) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.setAttribute('disabled', 'disabled');
            }
        }

        // İnputlara yazıldıkça kontrolü tetikle
        passwordInput.addEventListener('input', checkRules);
        confirmInput.addEventListener('input', checkRules);
    </script>
</body>
</html>