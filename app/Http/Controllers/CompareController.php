<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    // 1. Karşılaştırma Sayfasını Göster
    public function index()
    {
        // Session'dan seçilen ilan ID'lerini al, yoksa boş dizi döndür
        $compareIds = session()->get('compare', []);
        
        // Bu ID'lere ait ilanları veritabanından çek
        $listings = Listing::whereIn('id', $compareIds)->get();

        return view('compare', compact('listings'));
    }

    // 2. Karşılaştırmaya İlan Ekle
    public function add(Request $request)
    {
        $listingId = $request->listing_id;
        $compare = session()->get('compare', []);

        // İlan zaten eklendiyse uyarı ver
        if (in_array($listingId, $compare)) {
            return back()->with('error', 'Bu ilan zaten karşılaştırma listenizde!');
        }

        // Ekran bozulmasın diye maksimum 3 ilan sınırı koyalım
        if (count($compare) >= 3) {
            return back()->with('error', 'Aynı anda en fazla 3 ilan karşılaştırabilirsiniz.');
        }

        // İlanı listeye ekle ve Session'ı güncelle
        $compare[] = $listingId;
        session()->put('compare', $compare);

        return back()->with('success', 'İlan karşılaştırmaya eklendi!');
    }

    // 3. Karşılaştırmadan İlan Çıkar
    public function remove(Request $request)
    {
        $listingId = $request->listing_id;
        $compare = session()->get('compare', []);

        // İlanı dizide bul ve sil
        if (($key = array_search($listingId, $compare)) !== false) {
            unset($compare[$key]);
        }

        session()->put('compare', $compare);

        return back()->with('success', 'İlan karşılaştırmadan çıkarıldı.');
    }
}