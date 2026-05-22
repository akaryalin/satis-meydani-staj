<footer class="w-full bg-[#fdfdfd] border-t border-[#ddd] mt-20 pt-10 pb-10">
    <div class="max-w-[980px] mx-auto px-4">
        <div class="grid grid-cols-4 gap-8 text-[12px]">
            
            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Kurumsal</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('hakkimizda') }}" class="hover:underline hover:text-[#3B5999] transition">Hakkımızda</a></li>
                    <li><a href="{{ route('iletisim') }}" class="hover:underline hover:text-[#3B5999] transition">İletişim</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Hizmetlerimiz</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('doping') }}" class="hover:underline hover:text-[#3B5999] transition">Doping</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#333] mb-4 uppercase">Gizlilik ve Kullanım</h4>
                <ul class="space-y-2 text-gray-500">
                    <li><a href="{{ route('guvenli-alisveris') }}" class="hover:underline hover:text-[#3B5999] transition">Güvenli Alışverişin İpuçları</a></li>
                    <li><a href="{{ route('kullanim-kosullari') }}" class="hover:underline hover:text-[#3B5999] transition">Kullanım Koşulları</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-[#1d2a5b] mb-4 uppercase">Destek Merkezi</h4>
                <ul class="space-y-2">
                    <li>
                        {{-- Eğer feedback.create rotan yoksa hata vermesin diye # koyduk. Varsa {{ route('feedback.create') }} olarak kalabilir --}}
                        <a href="{{ route('feedback.create') }}" class="flex items-center gap-2 text-[#3b5998] font-bold hover:underline">
                            <span>💡</span> İstek, Öneri ve Şikayet Bildir
                        </a>
                    </li>
                    <li class="text-gray-400 mt-4 leading-relaxed">
                        Fikirleriniz bizim için değerlidir. Satış Meydanı'nı birlikte geliştirelim.
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-12 pt-6 border-t border-[#eee] text-center text-gray-400 text-[11px]">
            Copyright © 2024-2026 satismeydani.com
        </div>
    </div>
</footer>