<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB; // Fiş kesmek için DB sınıfını ekledik

class SubscriptionController extends Controller
{
    /**
     * 1. Paket Seçim Ekranını Göster
     */
    public function packages()
    {
        $user = Auth::user();
        
        if ($user->subscription_status === 'active') {
            return redirect('/profil')->with('info', 'Zaten aktif bir kurumsal mağaza aboneliğiniz bulunmaktadır.');
        }

        return view('packages');
    }

    /**
     * 2. Seçilen Pakete Göre İyzico Ödeme Formunu Başlatma
     */
    public function initialize(Request $httpRequest) 
    {
        $user = Auth::user();

        if ($user->subscription_status === 'active') {
            return redirect('/profil')->with('info', 'Zaten aktif bir kurumsal mağaza aboneliğiniz bulunmaktadır.');
        }

        // Dinamik Paket Mapping
        $plans = [
            'bronz' => ['name' => 'Bronz Mağaza Üyelik Paketi', 'price' => '500.0'],
            'gumus' => ['name' => 'Gümüş Mağaza Üyelik Paketi', 'price' => '1000.0'],
            'altin' => ['name' => 'Altın Mağaza Üyelik Paketi', 'price' => '2500.0'],
        ];

        // Gelen parametreyi kontrol et
        $selectedPlanKey = $httpRequest->query('plan', 'bronz');
        if (!array_key_exists($selectedPlanKey, $plans)) {
            $selectedPlanKey = 'bronz';
        }

        $currentPlan = $plans[$selectedPlanKey];

        $options = new \Iyzipay\Options();
        $options->setApiKey(env('IYZIPAY_API_KEY'));
        $options->setSecretKey(env('IYZIPAY_SECRET_KEY'));
        $options->setBaseUrl(env('IYZIPAY_BASE_URL'));

        $request = new \Iyzipay\Request\CreateCheckoutFormInitializeRequest();
        $request->setLocale(\Iyzipay\Model\Locale::TR);
        $request->setConversationId(uniqid('SUB_'));
        
        // Fiyatları basıyoruz
        $request->setPrice($currentPlan['price']);
        $request->setPaidPrice($currentPlan['price']);
        $request->setCurrency(\Iyzipay\Model\Currency::TL);
        $request->setBasketId("B_SUB_" . $user->id . "_" . $selectedPlanKey);
        $request->setPaymentGroup(\Iyzipay\Model\PaymentGroup::SUBSCRIPTION);
        $request->setCallbackUrl(route('subscription.callback'));
        $request->setEnabledInstallments(array(1)); 

        // Buyer (Alıcı) Bilgileri
        $buyer = new \Iyzipay\Model\Buyer(); 
        $buyer->setId("BY_" . $user->id);
        $buyer->setName($user->name);
        $buyer->setSurname("Mağazası");
        $buyer->setGsmNumber($user->company_phone ?? "+905555555555"); 
        $buyer->setEmail($user->email);
        $buyer->setIdentityNumber($user->tax_number ?? "74300864791"); 
        $buyer->setRegistrationAddress("Akhisar, Manisa"); 
        $buyer->setIp($httpRequest->ip() ?? "85.34.78.112"); 
        $buyer->setCity("Manisa");
        $buyer->setCountry("Turkey");
        $request->setBuyer($buyer);

        // Adres Tanımlamaları
        $shippingAddress = new \Iyzipay\Model\Address();
        $shippingAddress->setContactName($user->name);
        $shippingAddress->setCity("Manisa");
        $shippingAddress->setCountry("Turkey");
        $shippingAddress->setAddress("Akhisar, Manisa");
        $request->setShippingAddress($shippingAddress);

        $billingAddress = new \Iyzipay\Model\Address();
        $billingAddress->setContactName($user->name);
        $billingAddress->setCity("Manisa");
        $billingAddress->setCountry("Turkey");
        $billingAddress->setAddress("Akhisar, Manisa");
        $request->setBillingAddress($billingAddress);

        // Sepet İçeriği
        $basketItems = array();
        $firstBasketItem = new \Iyzipay\Model\BasketItem();
        $firstBasketItem->setId("PKT_" . strtoupper($selectedPlanKey));
        $firstBasketItem->setName($currentPlan['name']);
        $firstBasketItem->setCategory1("Abonelik");
        $firstBasketItem->setItemType(\Iyzipay\Model\BasketItemType::VIRTUAL); 
        $firstBasketItem->setPrice($currentPlan['price']);
        $basketItems[0] = $firstBasketItem;
        $request->setBasketItems($basketItems);

        $checkoutFormInitialize = \Iyzipay\Model\CheckoutFormInitialize::create($request, $options);
        
        if ($checkoutFormInitialize->getStatus() != 'success') {
            return redirect('/profil')->with('error', 'İyzico Bağlantı Hatası: ' . $checkoutFormInitialize->getErrorMessage());
        }

        $paymentContent = $checkoutFormInitialize->getCheckoutFormContent();

        // Ön yüze (Sipariş Özeti kısmına) paket adını ve fiyatını gönderiyoruz
        return view('payment', [
            'paymentContent' => $paymentContent,
            'packageName' => $currentPlan['name'],
            'packageDescription' => 'Kurumsal mağaza ayrıcalıkları ve ilan limitleri.',
            'packagePrice' => number_format((float)$currentPlan['price'], 2, ',', '.') . ' TL'
        ]);
    }

    /**
     * 3. Ödeme Sonrası Başarı ve Makam Yükseltme (AKILLI CALLBACK)
     */
    public function callback(Request $request)
    {
        $token = $request->token;

        if (!$token) {
            return redirect('/')->with('error', 'Abonelik işlemi için geçersiz token.');
        }

        $options = new \Iyzipay\Options();
        $options->setApiKey(env('IYZIPAY_API_KEY'));
        $options->setSecretKey(env('IYZIPAY_SECRET_KEY'));
        $options->setBaseUrl(env('IYZIPAY_BASE_URL'));

        $retrieveRequest = new \Iyzipay\Request\RetrieveCheckoutFormRequest();
        $retrieveRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $retrieveRequest->setToken($token);
        
        $checkoutForm = \Iyzipay\Model\CheckoutForm::retrieve($retrieveRequest, $options);

        if ($checkoutForm->getPaymentStatus() == 'SUCCESS') {
            
            // İyzico'dan dönen sepet ID'sinden kullanıcı ID'sini ve Plan tipini parçalayıp buluyoruz
            // BasketID formatımız: "B_SUB_5_altin"
            $basketId = $checkoutForm->getBasketId(); 
            $parts = explode('_', $basketId);
            $userId = $parts[2] ?? null;
            $planKey = $parts[3] ?? 'bronz'; // Hangi planı aldı?

            if ($userId) {
                // Kullanıcıyı veritabanından bul
                $user = User::find($userId);

                if ($user) {
                    // Sessizce tekrar giriş yaptırıyoruz
                    Auth::login($user);
                    
                    // 1. Kullanıcıyı Terfi Ettir (Zaten Olan Kod)
                    $user->update([
                        'account_type' => 'corporate',
                        'subscription_status' => 'active',
                        'iyzico_subscription_reference' => $checkoutForm->getPaymentId(), 
                        'subscription_ends_at' => now()->addMonth(), 
                    ]);

                    // 🚀 EKSİK OLAN KISIM: 2. Muhasebe (payments) Tablosuna Fiş Kes!
                    DB::table('payments')->insert([
                        'user_id' => $user->id,
                        'ad_id' => null, // Abonelikte ilan ID olmaz, boş kalmalı
                        'amount' => $checkoutForm->getPaidPrice(), // İyzico'dan çekilen net ödenen miktar
                        'currency' => 'TRY',
                        'payment_type' => 'subscription', // Admin panelinin "Kurumsal Üyelik" diye algılayacağı sihirli kelime!
                        'iyzico_token' => $token,
                        'status' => 'success',
                        'transaction_id' => $checkoutForm->getPaymentId(),
                        'raw_result' => json_encode($checkoutForm->getRawResult()), // Hata olursa diye iyzico json çıktısını da kaydediyoruz
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    return redirect('/profil')->with('success', 'Tebrikler! Mağaza paketi ödemeniz başarıyla alındı ve kurumsal haklarınız aktif edildi.');
                }
            }
        }

        return redirect('/')->with('error', 'Abonelik ödemesi gerçekleştirilemedi: ' . $checkoutForm->getErrorMessage());
    }

    /**
     * 4. Abonelik İptali ve Mağaza Kapatma
     */
    public function cancel()
    {
        $user = Auth::user();

        if ($user->subscription_status === 'active') {
            $user->update([
                'account_type' => 'individual',
                'subscription_status' => 'inactive',
                'iyzico_subscription_reference' => null,
            ]);

            return redirect('/profil')->with('success', 'Mağaza aboneliğiniz başarıyla iptal edildi. Hesabınız standart bireysel statüye düşürüldü.');
        }

        return redirect('/profil')->with('error', 'İptal edilecek aktif bir aboneliğiniz bulunmuyor.');
    }
}