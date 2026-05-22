<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Başarılı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-md w-full border-t-4 border-green-500">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Ödeme Başarılı!</h1>
        <p class="text-gray-600 mb-6">Tebrikler, ilanınız başarıyla vitrine taşındı ve 7 gün boyunca öne çıkarılacak.</p>
        
        @if(session('transaction_id'))
        <div class="bg-gray-50 p-3 rounded-lg text-sm text-gray-500 mb-6 border border-gray-100">
            İşlem No: <b>{{ session('transaction_id') }}</b>
        </div>
        @endif

        <a href="/" class="inline-block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-xl transition duration-200">
            Anasayfaya Dön
        </a>
    </div>
</body>
</html>