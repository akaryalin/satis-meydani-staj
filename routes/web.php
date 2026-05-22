<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use App\Models\Category;
use App\Models\Listing;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\SpamLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// 🟢 AKTİFLİK MOTORU
\Illuminate\Support\Facades\Event::listen(\Illuminate\Foundation\Http\Events\RequestHandled::class, function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        \App\Models\User::where('id', \Illuminate\Support\Facades\Auth::id())->update(['last_seen_at' => now()]);
    }
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ANA SAYFA VE ARAMA MOTORU
Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/listings/active/count', [ListingController::class, 'activeCount'])->name('listings.active.count');

// AJAX Tünelleri
Route::get('/api/categories/{id}/features', [\App\Http\Controllers\ListingController::class, 'getFeatures']);
Route::get('/api/categories/{id}/brands', [\App\Http\Controllers\ListingController::class, 'getBrands']);
Route::get('/api/brands/{id}/models', [\App\Http\Controllers\ListingController::class, 'getModels']);

// 2. GOOGLE ROTALARI
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
Route::post('/logout', [GoogleController::class, 'logout'])->name('logout');

// 3. STANDART GİRİŞ/KAYIT ROTALARI
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']); 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
// ŞİFRE SIFIRLAMA (FORGOT PASSWORD) ROTALARI
Route::get('/sifremi-unuttum', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/sifremi-unuttum', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/sifre-sifirla/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/sifre-sifirla', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.update');

// 🚀 E-POSTA DOĞRULAMA ROTALARI (Auth Grubu Dışında Kalmalı)
Route::get('/email/verify', function () { return view('auth.verify-email'); })->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/')->with('success', 'Tebrikler! E-posta adresiniz doğrulandı. Artık ilan verebilirsiniz.');
})->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Doğrulama linki tekrar gönderildi!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


// İLAN DETAY (Herkes)
Route::get('/ilan/{slug}', [ListingController::class, 'show'])->name('listings.show');
// SATICI VİTRİNİ
Route::get('/satici/{id}', [ProfileController::class, 'showSeller'])->name('seller.profile');

// YAPAY ZEKA ROTALARI
Route::post('/ai-aciklama-yaz', [AiController::class, 'generateDescription'])->name('ai.generate');
// Müşteri Temsilcisi Asistanı Rotası
Route::post('/ai-chat-support', [\App\Http\Controllers\AiController::class, 'chatSupport'])->name('ai.chat');

// =========================================================================
// 🚀 DIŞARIYA AÇIK ÖDEME DÖNÜŞ ROTALARI (Çerez Silinmesine Karşı Korumalı)
// =========================================================================
// Eski Doping Dönüşü
Route::post('/odeme-sonuc', [PaymentController::class, 'callback'])->name('payment.callback');
// YENİ Kurumsal Abonelik İyzico Dönüşü (AUTH KALKANININ DIŞINDA!)
Route::post('/kurumsal-abonelik/sonuc', [SubscriptionController::class, 'callback'])->name('subscription.callback');


// 4. SADECE GİRİŞ YAPANLARIN GÖREBİLECEĞİ ROTALAR (AUTH GRUBU)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // PROFİL İŞLEMLERİ
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/ilanlarim', [ListingController::class, 'myListings'])->name('listings.my');
    // GÜVENLİK VE KVKK ROTALARI
    Route::post('/profil/sifre-guncelle', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profil/dondur', [ProfileController::class, 'freeze'])->name('profile.freeze');
    Route::delete('/profil/sil', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // İLAN İŞLEMLERİ
    Route::delete('/ilanlarim/{id}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::get('/ilanlarim/{id}/duzenle', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/ilanlarim/{id}', [ListingController::class, 'update'])->name('listings.update');
    Route::get('/ilan-ver', [ListingController::class, 'create'])->name('listings.create');
    
    // 🚀 SPAM VE BOT KORUMASI (Rate Limiting): 1 dakikada en fazla 10 ilan açılabilir
    Route::post('/ilan-ver', [ListingController::class, 'store'])->name('listings.store')->middleware('throttle:10,1');
    
    // DURUM ROTALARI
    Route::get('/ilanlarim/yayindan-kalkanlar', [ListingController::class, 'inactiveListings'])->name('listings.inactive');
    Route::post('/ilanlarim/{id}/durum', [ListingController::class, 'toggleStatus'])->name('listings.toggleStatus');
    Route::post('/ilanlarim/{id}/satildi', [ListingController::class, 'markAsSold'])->name('listings.markAsSold');
    
    // FAVORİLER
    Route::post('/ilan/{id}/favori', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/ilanlarim/favoriler', [\App\Http\Controllers\FavoriteController::class, 'index'])->name('favorites.index');
    
    // BİLDİRİMLER
    Route::get('/bildirimler', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/bildirimler/{id}/oku', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::get('/bildirimler/{id}/git', [\App\Http\Controllers\NotificationController::class, 'readAndRedirect'])->name('notifications.readAndRedirect');
    Route::get('/bildirimleri-okundu-yap', [NotificationController::class, 'markAllAsRead'])->name('notifications.read.all');

    // SORU - CEVAP
    Route::post('/ilan/{listingId}/soru-sor', [\App\Http\Controllers\QuestionController::class, 'store'])->name('questions.store');
    Route::post('/soru/{questionId}/cevapla', [\App\Http\Controllers\QuestionController::class, 'reply'])->name('questions.reply');
    
    // FOTO SİL
    Route::delete('/ilan-resmi-sil/{imageId}', [ListingController::class, 'deleteImage'])->name('listings.deleteImage');

    // MESAJLAŞMA İŞLEMLERİ
    Route::put('/chat/message/{message}', [App\Http\Controllers\ChatController::class, 'update']);
    Route::delete('/chat/message/{message}', [App\Http\Controllers\ChatController::class, 'destroy']);
    Route::post('/chat/block/{user}', [App\Http\Controllers\ChatController::class, 'blockUser']);
    Route::post('/chat/report/{user}', [App\Http\Controllers\ChatController::class, 'reportUser']);
    Route::post('/chat/message/{messageId}/star', [App\Http\Controllers\ChatController::class, 'toggleStar']);
    Route::get('/chat/starred', [App\Http\Controllers\ChatController::class, 'starred'])->name('chat.starred');
    Route::get('/chat/conversation/{conversation}/load-more', [App\Http\Controllers\ChatController::class, 'loadMoreMessages'])->name('chat.loadMore');
    Route::post('/chat/start/{listing}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/mesajlar', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/mesajlar/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/mesajlar/{conversation}', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/{conversation}/read', [App\Http\Controllers\ChatController::class, 'markAsRead'])->name('chat.markRead');

    // VİTRİN
    Route::post('/ilanlarim/{id}/vitrin', [ListingController::class, 'makeShowcase'])->name('listings.makeShowcase');

    // DESTEK - GERİ BİLDİRİM - ŞİKAYET
    Route::get('/site-destek', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/site-destek', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::post('/listings/{id}/report', [\App\Http\Controllers\ListingController::class, 'report'])->name('listings.report');

    // KOLEKSİYON (TOPLU PAYLAŞIM) LİNKİ
    Route::get('/koleksiyon', [\App\Http\Controllers\ListingController::class, 'collection'])->name('listings.collection');
    
    // FAVORİ KLASÖRLEME ROTALARI
    Route::post('/favoriler/klasor-olustur', [\App\Http\Controllers\FavoriteController::class, 'createFolder'])->name('favorites.createFolder');
    Route::post('/favoriler/tasi/{favoriteId}', [\App\Http\Controllers\FavoriteController::class, 'moveToFolder'])->name('favorites.moveToFolder');
    Route::delete('/favoriler/klasor-sil/{folderId}', [\App\Http\Controllers\FavoriteController::class, 'deleteFolder'])->name('favorites.deleteFolder');

    // ==========================================
    // KURUMSAL MAĞAZA İŞLEMLERİ
    // ==========================================
    Route::get('/abonelik-paketleri', [App\Http\Controllers\SubscriptionController::class, 'packages'])->name('packages.index');
    Route::get('/kurumsal-abonelik', [SubscriptionController::class, 'initialize'])->name('subscription.initialize');
    // Abonelik İptal Rotası
    Route::post('/abonelik-iptal', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');

    Route::prefix('kurumsal')->name('corporate.')->group(function () {
        Route::get('/panel', [\App\Http\Controllers\EmployeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/personellerim', [\App\Http\Controllers\EmployeeController::class, 'index'])->name('employees');
        Route::post('/personellerim', [\App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
        Route::delete('/personellerim/{id}', [\App\Http\Controllers\EmployeeController::class, 'destroy'])->name('employees.destroy');
    });

    // Ödeme Ekranı (Test için)
    Route::get('/odeme-test', [PaymentController::class, 'showForm'])->name('payment.form');
});

// STATİK BİLGİLENDİRME SAYFALARI
Route::view('/odeme-basarili', 'payment-success')->name('payment.success');
Route::view('/odeme-basarisiz', 'payment-failed')->name('payment.failed');

// KARŞILAŞTIRMA VE DİĞERLERİ
Route::get('/karsilastir', [CompareController::class, 'index'])->name('compare.index');
Route::post('/karsilastir/ekle', [CompareController::class, 'add'])->name('compare.add');
Route::post('/karsilastir/cikar', [CompareController::class, 'remove'])->name('compare.remove');

// Bilgi Sayfaları
Route::view('/hakkimizda', 'pages.hakkimizda')->name('hakkimizda');
Route::view('/iletisim', 'pages.iletisim')->name('iletisim');
Route::view('/doping', 'pages.doping')->name('doping');
Route::view('/guvenli-alisveris', 'pages.guvenli-alisveris')->name('guvenli-alisveris');
Route::view('/kullanim-kosullari', 'pages.kullanim-kosullari')->name('kullanim-kosullari');


// ==========================================
// 🚀 ADMİN PANELİ 🚀
// ==========================================
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/send-announcement', [DashboardController::class, 'sendAnnouncement'])->name('admin.send.announcement');
    
    // 🚀 YENİ EKLENEN FİNANS VE RAPORLAR ROTASI
    Route::get('/finans', [DashboardController::class, 'finance'])->name('admin.finance');
    
    Route::get('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('admin.brands.index');
    Route::post('/brands', [\App\Http\Controllers\Admin\BrandController::class, 'store'])->name('admin.brands.store');
    Route::post('/brand-models', [\App\Http\Controllers\Admin\BrandController::class, 'storeModel'])->name('admin.brand_models.store');
    Route::delete('/brands/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'destroy'])->name('admin.brands.destroy');
    Route::delete('/brand-models/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'destroyModel'])->name('admin.models.destroy');
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::post('/users/{id}/verify', [\App\Http\Controllers\Admin\UserController::class, 'toggleVerify'])->name('admin.users.verify');
    Route::get('/listings', [\App\Http\Controllers\Admin\ListingController::class, 'index'])->name('admin.listings.index');
    Route::get('/listings/pending', [\App\Http\Controllers\Admin\ListingController::class, 'pending'])->name('admin.listings.pending');
    Route::get('/listings/pending/count', [\App\Http\Controllers\Admin\ListingController::class, 'pendingCount'])->name('admin.listings.pending.count');
    Route::post('/listings/{id}/approve', [\App\Http\Controllers\Admin\ListingController::class, 'approve'])->name('admin.listings.approve');
    Route::get('/pending-listings', [DashboardController::class, 'pendingListings'])->name('admin.listings.pending');
    Route::post('/listings/{id}/approve', [DashboardController::class, 'approveListing'])->name('admin.listings.approve');
    Route::post('/listings/{id}/reject', [DashboardController::class, 'rejectListing'])->name('admin.listings.reject');
    Route::delete('/listings/{id}', [\App\Http\Controllers\Admin\ListingController::class, 'destroy'])->name('admin.listings.destroy');
    Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::get('/categories/{id}/features', [\App\Http\Controllers\Admin\CategoryFeatureController::class, 'index'])->name('admin.category_features.index');
    Route::post('/categories/{id}/features', [\App\Http\Controllers\Admin\CategoryFeatureController::class, 'store'])->name('admin.category_features.store');
    Route::delete('/category-features/{id}', [\App\Http\Controllers\Admin\CategoryFeatureController::class, 'destroy'])->name('admin.category_features.destroy');
    Route::get('/reports', [\App\Http\Controllers\Admin\DashboardController::class, 'reports'])->name('admin.reports.index');
    Route::get('/feedbacks', [\App\Http\Controllers\Admin\DashboardController::class, 'feedbacks'])->name('admin.feedbacks.index');
    
    // ADMIN (ZABITA) BÖLÜMÜ
    Route::get('/admin/zabita', [SpamLogController::class, 'index'])->name('admin.spam_logs');
    Route::post('/admin/zabita/{id}/resolve', [SpamLogController::class, 'resolve'])->name('admin.resolve_spam');
    
    // EXCEL İŞLEMLERİ
    Route::get('/admin/excel-yukle', [App\Http\Controllers\Admin\ImportController::class, 'index'])->name('admin.excel.index');
    Route::post('/admin/excel-gercek-yukle', [App\Http\Controllers\Admin\ImportController::class, 'uploadRealExcel']);
});