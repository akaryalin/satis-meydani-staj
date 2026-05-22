<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Satış Meydanı') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        

        <script src="https://cdn.tailwindcss.com"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#edf0f5]">

        {{-- SENİN KENDİ NAVBAR'IN (Hiçbir şeye dokunmadan çağırıyoruz) --}}
        @include('navbar')

        {{-- SAYFA İÇERİĞİ (Artık $slot hatası vermeyecek) --}}
        <main>
            @yield('content')
        </main>

        {{-- FOOTER (Eğer sayfalarda görünmesini istiyorsan) --}}
        @include('footer')

        {{-- CHATBOT (Bozulmadan aynen duruyor) --}}
        <button id="chatbotToggle" class="fixed bottom-6 right-6 w-14 h-14 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:scale-110 transition-transform z-50">
            <i class="fas fa-comment-dots text-2xl"></i>
        </button>

        <div id="chatbotWindow" class="fixed bottom-24 right-6 w-80 md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 hidden flex flex-col z-50 overflow-hidden" style="height: 500px;">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4 text-white flex justify-between items-center shadow-md">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-black">SM</div>
                    <div>
                        <h3 class="font-bold text-sm">Akıllı Asistan</h3>
                        <span class="text-[10px] text-blue-100 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-400"></span> Çevrimiçi</span>
                    </div>
                </div>
                <button id="chatbotClose" class="text-white hover:text-gray-200"><i class="fas fa-times"></i></button>
            </div>

            <div id="chatMessages" class="flex-1 p-4 overflow-y-auto bg-gray-50 flex flex-col gap-3 text-sm">
                <div class="bg-white p-3 rounded-tr-xl rounded-bl-xl rounded-br-xl shadow-sm border border-gray-100 self-start max-w-[85%] text-gray-700">
                    Merhaba! Ben Satış Meydanı Akıllı Asistanı 👋 <br><br> Size en hızlı şekilde yardımcı olabilmem için lütfen aşağıdan bir konu seçin:
                </div>
            </div>

            <div id="chatTyping" class="px-4 pb-2 hidden">
                <div class="bg-gray-200 text-gray-500 text-xs px-3 py-1.5 rounded-full inline-block animate-pulse">
                    Asistan yazıyor...
                </div>
            </div>

            <div id="chatOptions" class="p-3 bg-white border-t border-gray-100 flex flex-col gap-2">
                <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="İlan Verme ve Düzenleme İşlemleri">📝 İlan Verme ve Düzenleme</button>
                <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="Üyelik ve Hesap İşlemleri">🔐 Üyelik ve Hesap İşlemleri</button>
                <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="Güvenli Alışveriş ve Şikayet">🛡️ Güvenli Alışveriş ve Şikayet</button>
                <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="İlanımı Nasıl Daha Hızlı Satarım?">🚀 İlanımı Nasıl Hızlı Satarım?</button>
                
                <button id="liveSupportBtn" class="hidden mt-2 bg-gradient-to-r from-red-500 to-orange-500 text-white text-center text-xs font-black p-2.5 rounded shadow-sm hover:scale-[1.02] transition-transform">
                    👤 Müşteri Temsilcisine Bağlan
                </button>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const toggleBtn = document.getElementById('chatbotToggle');
                const closeBtn = document.getElementById('chatbotClose');
                const windowDiv = document.getElementById('chatbotWindow');
                const messagesDiv = document.getElementById('chatMessages');
                const optionsBtns = document.querySelectorAll('.chat-option-btn');
                const liveSupportBtn = document.getElementById('liveSupportBtn');
                const typingIndicator = document.getElementById('chatTyping');
                let interactionCount = 0;

                toggleBtn.addEventListener('click', () => windowDiv.classList.remove('hidden'));
                closeBtn.addEventListener('click', () => windowDiv.classList.add('hidden'));

                function appendMessage(text, isUser = false) {
                    const div = document.createElement('div');
                    if(isUser) {
                        div.className = "bg-blue-600 text-white p-3 rounded-tl-xl rounded-bl-xl rounded-br-xl shadow-sm self-end max-w-[85%]";
                    } else {
                        div.className = "bg-white p-3 rounded-tr-xl rounded-bl-xl rounded-br-xl shadow-sm border border-gray-100 self-start max-w-[85%] text-gray-700";
                        text = text.replace(/\*\*(.*?)\*\*/g, '<b>$1</b>');
                    }
                    div.innerHTML = text;
                    messagesDiv.appendChild(div);
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                }

                optionsBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const topic = this.getAttribute('data-topic');
                        appendMessage(topic, true);
                        typingIndicator.classList.remove('hidden');
                        interactionCount++;
                        if(interactionCount >= 2) liveSupportBtn.classList.remove('hidden');

                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                        fetch("{{ route('ai.chat') }}", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                            body: JSON.stringify({ topic: topic })
                        })
                        .then(response => response.json())
                        .then(data => {
                            typingIndicator.classList.add('hidden');
                            if(data.success) appendMessage(data.message, false);
                            else appendMessage("Bağlantı hatası.", false);
                        });
                    });
                });

                liveSupportBtn.addEventListener('click', function() {
                    appendMessage("Müşteri Temsilcisine Bağlanmak istiyorum.", true);
                    setTimeout(() => {
                        appendMessage("Talebiniz oluşturuldu, mailiniz üzerinden dönüş yapacağız. 🙏", false);
                        liveSupportBtn.classList.add('hidden');
                    }, 1000);
                });
            });
        </script>
        @include('layouts.toast')
    </body>
</html>