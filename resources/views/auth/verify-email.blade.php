<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-posta Doğrulaması Bekleniyor - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { background-color: #edf0f5; font-family: 'lucida grande', tahoma, verdana, arial, sans-serif; } </style>
</head>
<body class="flex flex-col min-h-screen">
    
    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
    </div>

    <div class="flex-grow flex items-center justify-center mt-[-60px]">
        <div class="bg-white p-8 rounded-xl shadow-lg w-[450px] border border-[#d8dfea] text-center">
            
            <div class="bg-yellow-100 text-yellow-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-envelope-open-text text-4xl"></i>
            </div>
            
            <h2 class="text-2xl font-bold text-[#1d2a5b] mb-4">E-postanızı Doğrulayın</h2>
            
            <p class="text-gray-600 mb-6 text-sm leading-relaxed">
                İlan verebilmek ve sistemi tam yetkiyle kullanabilmek için gerçek bir kişi olduğunuzu doğrulamamız gerekiyor. 
                <br><br>
                Kayıt olurken girdiğiniz <strong>{{ Auth::user()->email }}</strong> adresine bir onay bağlantısı gönderdik. Lütfen gelen kutunuzu kontrol edin.
            </p>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 text-sm font-bold">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="bg-[#3B5999] text-white font-bold py-3 px-4 rounded border hover:bg-[#2d4373] w-full text-md transition shadow-md">
                    <i class="fas fa-paper-plane mr-2"></i> Onay Linkini Tekrar Gönder
                </button>
            </form>

            <div class="mt-6 border-t pt-4">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-600 text-sm font-semibold underline decoration-dotted transition">
                        Başka bir hesapla giriş yap
                    </button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>