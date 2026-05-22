@include('navbar')

<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-[800px] mx-auto mt-10 px-4 pb-20">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-black text-[#1d2a5b] mb-2 uppercase tracking-tight">Destek & Geri Bildirim Merkezi</h1>
        <p class="text-gray-500">Bize iletmek istediğiniz her türlü geri bildirimi aşağıdan seçerek gönderebilirsiniz.</p>
    </div>

    <form action="{{ route('feedback.store') }}" method="POST" class="bg-white border border-[#d8dfea] rounded-xl shadow-lg overflow-hidden">
        @csrf
        
        <div class="flex border-b border-[#d8dfea]">
            <input type="radio" name="type" id="type_request" value="İstek / Öneri" class="hidden peer/request" checked>
            <label for="type_request" class="flex-1 py-5 text-center font-black cursor-pointer transition-all peer-checked/request:bg-[#1d2a5b] peer-checked/request:text-white text-gray-500 hover:bg-gray-50">
                💡 İSTEK & ÖNERİ
            </label>

            <input type="radio" name="type" id="type_complaint" value="Şikayet" class="hidden peer/complaint">
            <label for="type_complaint" class="flex-1 py-5 text-center font-black cursor-pointer transition-all peer-checked/complaint:bg-[#dc2626] peer-checked/complaint:text-white text-gray-500 hover:bg-gray-50 border-l border-[#d8dfea]">
                ⚠️ ŞİKAYET BİLDİR
            </label>
        </div>

        <div class="p-8">
            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Konu Başlığı</label>
                <input type="text" name="subject" placeholder="Kısaca belirtiniz..." required 
                       class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#3b5998] transition-all text-sm">
            </div>

            <div class="mb-8">
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Detaylı Mesajınız</label>
                <textarea name="message" rows="6" placeholder="Bize detaylardan bahsedin..." required 
                          class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#3b5998] transition-all text-sm resize-none"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#1d2a5b] hover:bg-[#2d4373] text-white font-black py-4 rounded-lg shadow-md transition-all active:scale-[0.98] uppercase tracking-wider">
                Mesajı Gönder
            </button>
        </div>
    </form>
</div>