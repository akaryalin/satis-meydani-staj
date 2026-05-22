<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Başarısız</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-md w-full border-t-4 border-red-500">
        
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-times text-4xl text-red-500"></i>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Ödeme Alınamadı!</h1>
        <p class="text-gray-600 mb-6">İşleminiz sırasında bir sorun oluştu ve kartınızdan herhangi bir çekim yapılmadı.</p>
        
        @if(session('error'))
        <div class="bg-red-50 p-4 rounded-lg text-sm text-red-600 mb-6 border border-red-100 text-left flex items-start gap-3">
            <i class="fas fa-exclamation-circle mt-0.5"></i>
            <span><b>Hata Detayı:</b> {{ session('error') }}</span>
        </div>
        @endif

        <div class="flex gap-3">
            <a href="/" class="w-1/2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-xl transition duration-200">
                İptal Et
            </a>
            <a href="{{ route('payment.form') }}" class="w-1/2 bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-xl transition duration-200">
                Tekrar Dene
            </a>
        </div>

    </div>
</body>
</html>