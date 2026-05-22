<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    // 1. Yayında Olan (Aktif) İlanları Listele (Dünkü ekran)
    public function index()
    {
        $listings = Listing::with('user')->where('status', 'active')->latest()->get();
        return view('admin.listings.index', compact('listings'));
    }

    // 2. ⏳ GÜMRÜK: Sadece Onay Bekleyen (Pending) İlanları Getir
    public function pending()
    {
        $listings = Listing::with('user')->where('status', 'pending')->latest()->get();
        return view('admin.listings.pending', compact('listings'));
    }

    // 3. ✅ ONAYLA: İlanı Beklemeden Çıkarıp Vitrine (Active) Al
    // UYARI GİDERİLDİ: $id parametresine 'int' tipi eklendi
    public function approve(int $id)
    {
        $listing = Listing::findOrFail($id);
        $listing->status = 'active';
        $listing->save();

        return back()->with('success', 'Harika! İlan onaylandı ve anında ana sayfada vitrine çıktı.');
    }

    // 4. 🗑️ SİL VEYA REDDET: İlanı Sistemden Yok Et
    // UYARI GİDERİLDİ: $id parametresine 'int' tipi eklendi
    public function destroy(int $id)
    {
        Listing::findOrFail($id)->delete();
        return back()->with('success', 'İlan reddedildi ve sistemden kalıcı olarak silindi!');
    }

    // 5. 📡 CANLI RADAR: Bekleyen İlan Sayısını Söyler
    public function pendingCount()
    {
        $count = Listing::where('status', 'pending')->count();
        return response()->json(['count' => $count]);
    }
}