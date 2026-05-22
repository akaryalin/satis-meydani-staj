<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiController extends Controller
{
    public function generateDescription(Request $request)
    {
        $apiKey = trim(env('GEMINI_API_KEY')); 
        
        if(empty($apiKey)) {
            return response()->json(['success' => false, 'error' => 'API Anahtarı bulunamadı! .env dosyasını kontrol et.']);
        }

        // Blade'den gelen gerçek verileri karşılıyoruz
        $title = $request->input('title', 'Yeni İlan');
        $hints = $request->input('hints', ''); 
        $brand = $request->input('brand', ''); 
        $model = $request->input('model', ''); 
        
        // YAPAY ZEKANIN YALAN SÖYLEMESİNİ ENGELLEYEN YENİ KATI PROMPT
        $prompt = "Sen 'Satış Meydanı' adlı sitede ürününü satan dürüst bir satıcısın. 
        KURAL 1: KAFANDAN ASLA BİLGİ UYDURMA! Sana verilmeyen yılı, kilometreyi, rengi, paketi veya donanımı kesinlikle yazma.
        KURAL 2: 'Harika bir görev!', 'İşte metniniz:' gibi robotik girişler veya çıkışlar yapma. Sadece ilan açıklamasını ver.
        
        Marka: '{$brand}'
        Model: '{$model}'
        İlan Başlığı: '{$title}'
        Satıcının Püf Noktaları: '{$hints}'
        
        Görev: Sadece yukarıdaki gerçek bilgileri kullanarak doğal, samimi, şeffaf ve güven veren bir 'sahibinden' ilan açıklaması yaz. Tramer ve boya/değişen gibi bilgileri dürüstçe, alıcıyı kaçırmayacak pozitif bir dille ifade et.";

        try {
            // URL satırını şu şekilde değiştir:
$response = Http::withoutVerifying()->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $aiText = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Açıklama oluşturulamadı.';
                
                return response()->json([
                    'success' => true,
                    'description' => trim($aiText)
                ]);
            } else {
                Log::error('Gemini API Hatası: ' . $response->body());
                return response()->json(['success' => false, 'error' => 'Google API isteği reddetti.']);
            }

        } catch (\Exception $e) {
            Log::error('Bağlantı Hatası: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'API Sunucusuna bağlanılamadı.']);
        }
    }
    public function chatSupport(Request $request)
    {
        $apiKey = trim(env('GEMINI_API_KEY')); 
        
        if(empty($apiKey)) {
            return response()->json(['success' => false, 'error' => 'API Anahtarı bulunamadı!']);
        }

        $topic = $request->input('topic', 'Genel Destek');
        
        // ASİSTANIN KİMLİĞİ VE SINIRLARI
        $prompt = "Sen 'Satış Meydanı' adlı ikinci el ilan ve alışveriş sitesinin resmi Akıllı Müşteri Temsilcisisin. 
        KURAL 1: Kullanıcının sorusu ilan verme, üyelik, site kuralları veya güvenli alışveriş ile ilgili değilse (örneğin matematik sorusu sorarsa veya yemek tarifi isterse) kibarca 'Ben sadece Satış Meydanı platformu hakkında destek verebilirim' de.
        KURAL 2: Konuşmaların kibar, çözüm odaklı ve çok kısa olsun. Destan yazma. Maddeleme kullanabilirsin.
        KURAL 3: Emoji kullan ama abartma.
        
        Kullanıcının Seçtiği/Sorduğu Konu: '{$topic}'
        
        Yukarıdaki kurallara uyarak kullanıcıya profesyonel bir destek yanıtı ver.";

        try {
            // Kotası en geniş olan latest motorunu kullanıyoruz
            $response = Http::withoutVerifying()->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $aiText = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Şu an sistemde ufak bir yoğunluk var, lütfen birazdan tekrar deneyin.';
                
                return response()->json([
                    'success' => true,
                    'message' => trim($aiText)
                ]);
            } else {
                \Log::error('Chatbot API Hatası: ' . $response->body());
                return response()->json(['success' => false, 'error' => 'Asistan şu an cevap veremiyor.']);
            }

        } catch (\Exception $e) {
            \Log::error('Chatbot Bağlantı Hatası: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Sunucuya bağlanılamadı.']);
        }
    }
}