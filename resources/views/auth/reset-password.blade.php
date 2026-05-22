<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Şifre Belirle - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; background-color: #edf0f5; } </style>
</head>
<body class="flex flex-col min-h-screen">

    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
    </div>

    <div class="flex-grow flex items-center justify-center mt-[-60px] py-10">
        <div class="bg-white p-8 rounded-lg shadow-md w-[400px] border border-[#d8dfea]">
            <h2 class="text-2xl font-bold text-[#1d2a5b] mb-6 text-center border-b pb-3">Yeni Şifrenizi Belirleyin</h2>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm shadow-sm">
                    <ul class="list-none space-y-1">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                {{-- Token ve Email gizli olarak gönderilir --}}
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Yeni Şifre</label>
                    <input type="password" id="password" name="password" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999]">
                    
                    <div class="text-[11px] text-gray-500 mt-2 space-y-1 bg-gray-50 p-3 rounded border border-gray-100 shadow-inner">
                        <p id="rule-length" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az 8 karakter</p>
                        <p id="rule-mixed" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Büyük ve küçük harf</p>
                        <p id="rule-number" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> En az bir rakam</p>
                        <p id="rule-symbol" class="transition-colors duration-200"><i class="fas fa-times text-red-500 w-4"></i> Özel sembol (!, @, * vb.)</p>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Yeni Şifre (Tekrar)</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999]">
                    <p id="rule-match" class="text-[11px] mt-1 transition-colors duration-200 hidden"><i class="fas fa-check text-green-500 w-4"></i> Şifreler eşleşiyor</p>
                </div>

                <button type="submit" id="submitBtn" class="bg-[#ffe838] text-black font-bold py-3 px-4 rounded border border-[#dcb808] hover:bg-[#ffd600] w-full text-lg transition shadow-sm opacity-50 cursor-not-allowed" disabled>
                    Şifremi Güncelle
                </button>
            </form>
        </div>
    </div>

    <script>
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

            if (allPassed && passwordsMatch && pass.length > 0) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.setAttribute('disabled', 'disabled');
            }
        }

        passwordInput.addEventListener('input', checkRules);
        confirmInput.addEventListener('input', checkRules);
    </script>
</body>
</html>