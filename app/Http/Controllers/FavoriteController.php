<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\FavoriteFolder; // YENİ: Klasör modelini dahil ettik
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // 1. İLANI FAVORİYE EKLER VEYA ÇIKARIR (Klasör seçimi eklendi)
    public function toggle(Request $request, int $id)
    {
        $userId = Auth::id();
        
        // Bu kullanıcı, bu ilanı daha önce favorilemiş mi diye veritabanına bakıyoruz
        $favorite = Favorite::where('user_id', $userId)->where('listing_id', $id)->first();

        if ($favorite) {
            // Eğer veritabanında varsa SİL (Favoriden Çıkar)
            $favorite->delete();
            return redirect()->back()->with('success', 'İlan favorilerinizden çıkarıldı.');
        } else {
            // Eğer veritabanında yoksa EKLE (Kalbi Doldur ve Varsa Klasöre At)
            Favorite::create([
                'user_id' => $userId,
                'listing_id' => $id,
                'folder_id' => $request->folder_id // 🚀 Kullanıcının seçtiği klasörü kaydeder
            ]);
            return redirect()->back()->with('success', 'İlan favorilerinize eklendi 🤍');
        }
    }

    // 2. KULLANICININ FAVORİ İLANLARINI VE KLASÖRLERİNİ LİSTELER 
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Kullanıcının oluşturduğu klasörleri getir
        $folders = FavoriteFolder::where('user_id', $userId)->latest()->get();

        // Temel Sorguyu Başlat
        $query = Favorite::where('user_id', $userId)->with(['listing', 'folder']);

        // 🚀 FİLTRELEME: Eğer URL'de bir klasöre tıklandıysa sadece o klasörü getir
        if ($request->filled('folder')) {
            $query->where('folder_id', $request->folder);
        }

        $favorites = $query->latest()->get();
        
        // Arayüzde hangi klasörün aktif olduğunu bilmek için
        $activeFolder = $request->folder;

        return view('listings.favorites', compact('favorites', 'folders', 'activeFolder'));
    }

    // 3. YENİ KLASÖR OLUŞTURUR
    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        FavoriteFolder::create([
            'user_id' => Auth::id(),
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Yeni klasör başarıyla oluşturuldu! 📁');
    }

    // 4. FAVORİYİ KLASÖRE TAŞIR
    public function moveToFolder(Request $request, int $favoriteId)
    {
        $favorite = Favorite::findOrFail($favoriteId);
        
        // Güvenlik: Sadece kendi favorisini taşıyabilir
        if ($favorite->user_id != Auth::id()) {
            abort(403, 'Yetkiniz yok.');
        }

        // Seçilen klasörün ID'sini kaydet (Boş gelirse 'Tüm Favoriler'e döner)
        $favorite->update([
            'folder_id' => $request->folder_id
        ]);

        return redirect()->back()->with('success', 'İlan klasöre taşındı!');
    }

    // 5. KLASÖRÜ SİLER
    public function deleteFolder(int $folderId)
    {
        $folder = FavoriteFolder::findOrFail($folderId);
        
        // Güvenlik
        if ($folder->user_id != Auth::id()) {
            abort(403, 'Yetkiniz yok.');
        }

        // Klasör silindiğinde içindeki favorilerin folder_id'si otomatik NULL olur 
        // (Veritabanında onDelete('set null') ayarlamıştık)
        $folder->delete();

        return redirect()->route('favorites.index')->with('success', 'Klasör silindi. İçindeki ilanlar ana favorilerinize geri döndü.');
    }
}