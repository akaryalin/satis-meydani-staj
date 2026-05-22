<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\Models\Listing;

class PaymentController extends Controller
{
    public function showForm(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Ödeme yapmak için giriş yapmalısınız.');
        }

        $user = Auth::user();

        // İlan ID'sini alıyoruz
        $adId = $request->ad_id ?? 1; 
        
        // Yine de hafızaya yazalım ne olur ne olmaz
        session(['doping_ad_id' => $adId]);

        // 2. İyzico Ayarları
        $options = new \Iyzipay\Options();
        $options->setApiKey(env('IYZIPAY_API_KEY'));
        $options->setSecretKey(env('IYZIPAY_SECRET_KEY'));
        $options->setBaseUrl(env('IYZIPAY_BASE_URL'));

        // 3. Ödeme Formu İsteği
        $iyziRequest = new \Iyzipay\Request\CreateCheckoutFormInitializeRequest();
        $iyziRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $iyziRequest->setConversationId(uniqid()); 
        $iyziRequest->setPrice("100.0"); 
        $iyziRequest->setPaidPrice("100.0");
        $iyziRequest->setCurrency(\Iyzipay\Model\Currency::TL);
        $iyziRequest->setBasketId("B" . rand(1000, 9999)); 
        $iyziRequest->setPaymentGroup(\Iyzipay\Model\PaymentGroup::LISTING);
        
        // 🚀 KİLİT ÇÖZÜM BURADA: İyzico'ya "Geri dönerken ilan numarasını da (ad_id) yanında getir" diyoruz!
        $iyziRequest->setCallbackUrl(route('payment.callback', ['ad_id' => $adId]));
        
        $iyziRequest->setEnabledInstallments(array(2, 3, 6, 9));

        // 4. Alıcı Bilgileri
        $buyer = new \Iyzipay\Model\Buyer();
        $buyer->setId($user->id); 
        $buyer->setName($user->name); 
        $buyer->setSurname("Kullanıcı"); 
        $buyer->setGsmNumber("+905555555555"); 
        $buyer->setEmail($user->email); 
        $buyer->setIdentityNumber("74300864791"); 
        $buyer->setRegistrationAddress("Akhisar, Manisa"); 
        $buyer->setIp(request()->ip()); 
        $buyer->setCity("Manisa");
        $buyer->setCountry("Turkey");
        $iyziRequest->setBuyer($buyer);

        // 5. Fatura ve Kargo Adresi
        $billingAddress = new \Iyzipay\Model\Address();
        $billingAddress->setContactName($user->name);
        $billingAddress->setCity("Manisa");
        $billingAddress->setCountry("Turkey");
        $billingAddress->setAddress("Akhisar, Manisa");
        $iyziRequest->setBillingAddress($billingAddress);
        $iyziRequest->setShippingAddress($billingAddress);

        // 6. Sepetteki Ürün
        $basketItems = array();
        $firstBasketItem = new \Iyzipay\Model\BasketItem();
        $firstBasketItem->setId("DOPING-" . $adId); // Sepet ID'sine de ilan numarasını yazdık
        $firstBasketItem->setName("Anasayfa Vitrin Dopingi");
        $firstBasketItem->setCategory1("Doping");
        $firstBasketItem->setItemType(\Iyzipay\Model\BasketItemType::VIRTUAL);
        $firstBasketItem->setPrice("100.0");
        $basketItems[0] = $firstBasketItem;
        $iyziRequest->setBasketItems($basketItems);

        // 7. Formu Al ve Gönder
        $checkoutFormInitialize = \Iyzipay\Model\CheckoutFormInitialize::create($iyziRequest, $options);
        $paymentContent = $checkoutFormInitialize->getCheckoutFormContent();

        return view('payment', compact('paymentContent'));
    }

    public function callback(Request $request)
    {
        $token = $request->token;

        if (!$token) {
            return redirect()->route('payment.failed')->with('error', 'Geçersiz işlem anahtarı.');
        }

        $options = new \Iyzipay\Options();
        $options->setApiKey(env('IYZIPAY_API_KEY'));
        $options->setSecretKey(env('IYZIPAY_SECRET_KEY'));
        $options->setBaseUrl(env('IYZIPAY_BASE_URL'));

        $retrieveRequest = new \Iyzipay\Request\RetrieveCheckoutFormRequest();
        $retrieveRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $retrieveRequest->setToken($token);

        $checkoutForm = \Iyzipay\Model\CheckoutForm::retrieve($retrieveRequest, $options);

        $rawResultString = $checkoutForm->getRawResult();
        $cleanJson = json_encode(json_decode($rawResultString, true));
        
        // 🚀 İKİNCİ KİLİT ÇÖZÜM: Önce URL'den gelen kesin ad_id değerini al, yoksa hafızaya bak.
        $adId = $request->ad_id ?? session('doping_ad_id');

        if ($checkoutForm->getStatus() == 'success' && $checkoutForm->getPaymentStatus() == 'SUCCESS') {
            
            // VERİTABANI KAYDI 
            DB::table('payments')->insert([
                'user_id' => auth()->id() ?? 1, 
                'ad_id' => $adId,
                'amount' => $checkoutForm->getPaidPrice(),
                'currency' => 'TRY',
                'payment_type' => 'doping',
                'iyzico_token' => $token,
                'status' => 'success',
                'transaction_id' => $checkoutForm->getPaymentId(),
                'raw_result' => $cleanJson,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // İlan tablosunu güncelle 
            if ($adId) {
                Listing::where('id', $adId)->update([
                    'is_showcase' => 1,
                    'showcase_until' => now()->addDays(7)
                ]);
            }

            session()->forget('doping_ad_id');
            return redirect()->route('payment.success')->with('transaction_id', $checkoutForm->getPaymentId());

        } else {
            
            DB::table('payments')->insert([
                'user_id' => auth()->id() ?? 1,
                'ad_id' => $adId,
                'amount' => 0,
                'payment_type' => 'doping',
                'iyzico_token' => $token,
                'status' => 'failed',
                'raw_result' => $cleanJson,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('payment.failed')->with('error', $checkoutForm->getErrorMessage());
        }
    }
}