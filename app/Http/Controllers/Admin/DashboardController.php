<?php

namespace App\Http\Controllers\Admin; 

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\User;
use App\Models\Report;
use App\Models\SiteFeedback;
use App\Notifications\SystemAnnouncement;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Dinamik sorgular için eklendi

class DashboardController extends Controller
{
    public function index()
    {
        // Veritabanından istatistikleri çekiyoruz (Ana Sayfa İçin)
        $totalListings = Listing::count();
        $totalUsers = User::count();
        $pendingListings = Listing::where('status', 'pending')->count(); // Onay bekleyenleri de panele yansıtmak için eklendi.

        return view('admin.dashboard', compact('totalListings', 'totalUsers', 'pendingListings'));
    }

    public function finance()
    {
        // 1. İstatistikler (Veritabanındaki 'corporate' değerine göre düzeltildi)
        $activeCorporateCount = \App\Models\User::where('account_type', 'corporate')->where('subscription_status', 'active')->count();
        $pendingCorporateCount = \App\Models\User::where('account_type', 'corporate')->where('subscription_status', '!=', 'active')->count();
        
        // 'corporate' olmayan herkesi bireysel kabul ediyoruz
        $individualCount = \App\Models\User::where('account_type', '!=', 'corporate')->count();

        // 2. Gelirler
        $dopingRevenue = \Illuminate\Support\Facades\DB::table('payments')->where('payment_type', 'doping')->where('status', 'success')->sum('amount');
        $corporateRevenue = \Illuminate\Support\Facades\DB::table('payments')->where('payment_type', 'subscription')->where('status', 'success')->sum('amount');
        $totalRevenue = $dopingRevenue + $corporateRevenue;

        // 3. Son İşlemler Tablosu
        $recentTransactions = \Illuminate\Support\Facades\DB::table('payments')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select('payments.*', 'users.name as user_name', 'users.email')
            ->where('payments.status', 'success')
            ->orderBy('payments.created_at', 'desc')
            ->take(10) // Son 10 işlem
            ->get();

        return view('admin.finance.index', compact(
            'activeCorporateCount',
            'pendingCorporateCount',
            'individualCount',
            'dopingRevenue',
            'corporateRevenue',
            'totalRevenue',
            'recentTransactions'
        ));
    }

    // 📢 TÜM KULLANICILARA SİSTEM DUYURUSU GÖNDERME MOTORU
    public function sendAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'icon' => 'nullable|string'
        ]);

        $users = User::all();
        Notification::send($users, new SystemAnnouncement($request->title, $request->message, $request->icon));

        return redirect()->back()->with('success', 'Tebrikler! Duyuru sistemdeki tüm kullanıcılara iletildi.');
    }

    // 1. ONAY BEKLEYEN İLANLARI LİSTELE
    public function pendingListings()
    {
        $pendingListings = Listing::with('user')->where('status', 'pending')->latest()->get();
        return view('admin.pending_listings', compact('pendingListings'));
    }

    // 2. İLANI ONAYLA (P1132 Hatası Çözüldü: int eklendi)
    public function approveListing(int $id)
    {
        $listing = Listing::findOrFail($id);
        $listing->status = 'active'; 
        $listing->save();

        if($listing->user) {
            $listing->user->notify(new SystemAnnouncement(
                'İlanınız Yayında!', 
                "Tebrikler, '{$listing->title}' başlıklı ilanınız vitrine alındı.", 
                '✅'
            ));
        }

        return redirect()->back()->with('success', 'İlan başarıyla onaylandı.');
    }

    // 3. İLANI REDDET (P1132 Hatası Çözüldü: int eklendi)
    public function rejectListing(Request $request, int $id)
    {
        $listing = Listing::findOrFail($id);
        $listing->status = 'rejected'; 
        $listing->save();

        $sebep = $request->input('reason', 'Platform kurallarına uymayan içerik.');

        if($listing->user) {
            $listing->user->notify(new SystemAnnouncement(
                'İlanınız Onaylanmadı', 
                "Maalesef '{$listing->title}' başlıklı ilanınız şu sebeple reddedildi: {$sebep}", 
                '❌'
            ));
        }

        return redirect()->back()->with('success', 'İlan reddedildi.');
    }

    // ⚠️ ŞİKAYETLER VE İHBAR HATTI EKRANI
    public function reports()
    {
        // Hibrit sistem: İlan, Eski Kullanıcı Sistemi, Yeni Reporter ve Reported ilişkileriyle çekiyoruz
        $reports = Report::with(['listing', 'user', 'reporter', 'reported'])->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    // SİTE İSTEK & ÖNERİLERİ
    public function feedbacks()
    {
        $feedbacks = SiteFeedback::with('user')->latest()->get();
        return view('admin.feedbacks', compact('feedbacks'));
    }
}