<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // İŞTE SİHİRLİ SATIR

class NotificationController extends Controller
{
    // 1. BİLDİRİMLER SAYFASINI GÖSTERİR
    public function index()
    {
        // Doğrudan modeli çağırıyoruz ki Laravel şaşmıyor
        $user = User::find(Auth::id());
        $notifications = $user->notifications;
        
        return view('notifications.index', compact('notifications'));
    }

    // 2. BİLDİRİMİ SADECE "OKUNDU" OLARAK İŞARETLER (Sayfada kalmak isteyenler için)
    public function markAsRead(string $id)
    {
        $user = User::find(Auth::id());
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead(); 
        
        return redirect()->back();
    }

    // 🚀 3. YENİ EKLENEN TÜNEL MOTORU: Hem okundu yapar, hem linke fırlatır!
    public function readAndRedirect(string $id)
    {
        // Sihirli satırımızla kullanıcıyı güvenle buluyoruz
        $user = User::find(Auth::id());
        
        // Tıklanan bildirimi buluyoruz
        $notification = $user->notifications()->findOrFail($id);
        
        // 1. İşlem: Bildirimi anında "Okundu" yap!
        $notification->markAsRead();

        // 2. İşlem: Eğer bildirimin içinde bir link (url) varsa, kişiyi oraya ışınla!
        if (isset($notification->data['url'])) {
            return redirect($notification->data['url']);
        }

        // Eğer eski bir bildirimse ve içinde link yoksa, olduğu sayfada kalsın
        return redirect()->back();
    }

    // 🚀 4. TÜMÜNÜ OKUNDU İŞARETLE MOTORU (YENİ EKLENDİ)
    public function markAllAsRead()
    {
        $user = User::find(Auth::id());
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }
        
        return redirect()->back()->with('success', 'Tüm bildirimler okundu olarak işaretlendi.');
    }
}