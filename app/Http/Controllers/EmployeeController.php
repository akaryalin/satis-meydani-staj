<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    // 1. PATRONUN PERSONELLERİNİ LİSTELER
    public function index()
    {
        $user = Auth::user();
        
        // Güvenlik: Sadece Kurumsal Hesaplar (Patronlar) buraya girebilir
        if (!$user->isCorporate()) {
            return redirect('/')->with('error', 'Bu sayfaya sadece Kurumsal Hesaplar erişebilir.');
        }

        // Modelde yazdığımız o sihirli fonksiyonla personelleri çek ve aktif ilan sayılarını say
        $employees = $user->employees()
            ->withCount(['listings as active_count' => function($q) {
                $q->where('status', 'active');
            }])
            ->latest()
            ->get();
        
        return view('corporate.employees', compact('employees'));
    }

    // 2. YENİ PERSONEL EKLER
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isCorporate()) { abort(403); }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee',               // Rolü "Çalışan" yap
            'parent_id' => $user->id,           // Patronun ID'sini bağla
            'company_name' => $user->company_name, // Şirket adını patrondan miras al
            'account_type' => 'corporate',      // Hesabı kurumsal olarak işaretle
        ]);

        return redirect()->back()->with('success', 'Personel başarıyla eklendi! Artık kendi mail ve şifresiyle giriş yapıp sizin adınıza ilan girebilir.');
    }

    // 3. PERSONELİ SİLER (Yetkisini Alır)
    public function destroy(int $id)
    {
        $user = Auth::user();
        $employee = User::findOrFail($id);

        // Güvenlik: Sadece kendi personelini silebilir (Başkası URL'den ID sallayarak silemesin)
        if ($employee->parent_id !== $user->id) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        // İstersen burada adamın girdiği ilanları da silebilirsin ama 
        // patronlar genelde eleman gitse de ilan kalsın ister. O yüzden sadece hesabı siliyoruz.
        $employee->delete();

        return redirect()->back()->with('success', 'Personel sistemden başarıyla silindi ve yetkileri alındı.');
    }
   // KURUMSAL YÖNETİM PANELİ (DASHBOARD)
    public function dashboard()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        if (!$user->isCorporate()) {
            return redirect('/')->with('error', 'Bu sayfaya sadece Kurumsal Hesaplar erişebilir.');
        }

        $teamIds = $user->employees()->pluck('id')->toArray();
        $teamIds[] = $user->id;

        // 1. İSTATİSTİKLER
        $activeListingsCount = \App\Models\Listing::whereIn('user_id', $teamIds)->where('status', 'active')->count();
        $soldListingsCount = \App\Models\Listing::whereIn('user_id', $teamIds)->where('status', 'sold')->count();
        $employeeCount = count($teamIds) - 1;
        $unreadMessagesCount = \App\Models\Message::whereHas('conversation', function($q) use ($teamIds) {
                $q->whereIn('sender_id', $teamIds)->orWhereIn('receiver_id', $teamIds);
            })->whereNotIn('user_id', $teamIds)->where('is_read', false)->count();

        // 2. PERSONELLER TABLOSU
        $employees = $user->employees()
            ->withCount(['listings as active_count' => function($q) { $q->where('status', 'active'); }])
            ->withCount(['listings as sold_count' => function($q) { $q->where('status', 'sold'); }])
            ->latest()->get();

        // 3. İLANLAR TABLOSU (Tüm Ekibin)
        $listings = \App\Models\Listing::whereIn('user_id', $teamIds)->with('user')->latest()->get();

        // 4. MESAJLAR TABLOSU (Ortak Havuz)
        $conversations = \App\Models\Conversation::whereIn('sender_id', $teamIds)
            ->orWhereIn('receiver_id', $teamIds)
            ->with(['listing', 'sender', 'receiver', 'messages' => function($q) {
                $q->latest(); // Son mesajları getir
            }])
            ->orderByDesc('updated_at')
            ->get();

        return view('corporate.dashboard', compact(
            'activeListingsCount', 'soldListingsCount', 'employeeCount', 
            'unreadMessagesCount', 'employees', 'listings', 'conversations', 'user', 'teamIds'
        ));
    }
}