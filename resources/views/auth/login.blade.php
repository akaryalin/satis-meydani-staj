<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#edf0f5] font-sans h-screen flex flex-col">

    {{-- ÜST BAR --}}
    @include('navbar')
    
    <div class="flex-1 flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-sm border border-[#d8dfea] w-[400px]">
            <h2 class="text-2xl font-bold text-[#1d2a5b] mb-6 text-center border-b pb-4">Giriş Yap</h2>
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm font-bold text-center">
                    {{ session('error') }}
                </div>
            @endif
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">E-Posta Adresi</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3b5998] bg-gray-50">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Şifre</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3b5998] bg-gray-50">
                </div>
                <button type="submit" class="w-full bg-[#3B5999] text-white font-bold py-3 rounded hover:bg-[#2d4373] transition shadow-md">
                    Giriş Yap
                </button>
            </form>
            
            <div class="mt-6 text-center text-sm text-gray-600 border-t pt-4">
                Hesabın yok mu? <a href="{{ route('register') }}" class="text-[#3b5998] font-bold hover:underline">Hemen Üye Ol</a>
            </div>
        </div>
    </div>
</body>
</html>