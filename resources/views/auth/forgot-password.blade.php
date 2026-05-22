<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifremi Unuttum - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; background-color: #edf0f5; } </style>
</head>
<body class="flex flex-col min-h-screen">

    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
    </div>

    <div class="flex-grow flex items-center justify-center mt-[-60px]">
        <div class="bg-white p-8 rounded-lg shadow-md w-[400px] border border-[#d8dfea] text-center">
            
            <div class="bg-blue-100 text-blue-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-key text-3xl"></i>
            </div>

            <h2 class="text-2xl font-bold text-[#1d2a5b] mb-2">Şifreni mi Unuttun?</h2>
            <p class="text-gray-500 text-sm mb-6">Sisteme kayıtlı e-posta adresini gir, sana şifreni sıfırlaman için bir bağlantı gönderelim.</p>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-4 text-sm font-bold shadow-sm">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4 text-sm shadow-sm">
                    @foreach ($errors->all() as $error)
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4 text-left">
                    <label class="block text-gray-700 text-sm font-bold mb-2">E-posta Adresin</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#3B5999] focus:ring-1 focus:ring-[#3B5999]">
                </div>

                <button type="submit" class="bg-[#3B5999] text-white font-bold py-2.5 px-4 rounded border border-[#29487d] hover:bg-[#2d4373] w-full text-md transition shadow-sm mb-3">
                    Sıfırlama Linki Gönder
                </button>
                
                <a href="/" class="text-sm text-gray-500 hover:text-[#3B5999] font-semibold underline decoration-dotted">Vazgeç ve Giriş Yap</a>
            </form>
        </div>
    </div>
</body>
</html>