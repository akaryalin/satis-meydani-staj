<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ilan;                 // İlan Modelini çağırıyoruz
use Illuminate\Support\Facades\Auth; // Giriş yapan kullanıcıyı almak için

class IlanController extends Controller
{
    // 1. İlan verme formunu gösteren sayfa
    public function create()
    {
        return view('ilan.olustur');
    }

    // 2. Formdan gelen verileri kaydeden fonksiyon
    public function store(Request $request)
    {
        // A) Gelen verileri kontrol et (Validation)
        $request->validate([
            'baslik' => 'required|max:255',
            'fiyat' => 'required|numeric',
            'aciklama' => 'required',
            'kategori' => 'nullable|string',
            'resim' => 'image|nullable|max:10240' // Resim zorunlu değil, max 10MB
        ]);

        // B) Resim varsa yükle
        $resimYolu = null;
        if ($request->hasFile('resim')) {
            // Resmi 'storage/app/public/ilanlar' klasörüne kaydeder
            $resimYolu = $request->file('resim')->store('ilanlar', 'public');
        }

        // C) Veritabanına kaydet
        Ilan::create([
            'baslik' => $request->baslik,
            'fiyat' => $request->fiyat,
            'aciklama' => $request->aciklama,
            'kategori' => $request->kategori,
            'resim' => $resimYolu,
            'user_id' => Auth::id(), // Şu an giriş yapmış olan kullanıcının ID'si
        ]);

        // D) Anasayfaya yönlendir
        return redirect()->route('dashboard');
    }
    // İlanı Siler
    public function destroy($id)
    {
        // 1. İlanı bul
        $ilan = Ilan::findOrFail($id);

        // 2. Güvenlik: Başkasının ilanını silmeye çalışıyorsa durdur!
        if ($ilan->user_id !== Auth::id()) {
            abort(403, 'Bu işlem için yetkiniz yok.');
        }

        // 3. Sil ve Geri Dön
        $ilan->delete();
        return back()->with('success', 'İlan silindi.');
    }
    // 1. Düzenleme Formunu Gösterir
    public function edit($id)
    {
        $ilan = Ilan::findOrFail($id);

        // Güvenlik: Başkasının ilanını düzenleyemesin
        if ($ilan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('ilan.duzenle', compact('ilan'));
    }

    // 2. Değişiklikleri Kaydeder
    public function update(Request $request, $id)
    {
        $ilan = Ilan::findOrFail($id);

        // Güvenlik Kontrolü
        if ($ilan->user_id !== Auth::id()) {
            abort(403);
        }

        // Doğrulama (Validation)
        $request->validate([
            'baslik' => 'required|max:255',
            'fiyat' => 'required|numeric',
            'aciklama' => 'required',
        ]);

        // Verileri Güncelle
        $ilan->update([
            'baslik' => $request->baslik,
            'fiyat' => $request->fiyat,
            'aciklama' => $request->aciklama,
            'kategori' => $request->kategori,
        ]);

        // Resim varsa güncelle (Eskisini silip yenisini koymak gerekir ama şimdilik basit tutalım)
        if ($request->hasFile('resim')) {
             $resimYolu = $request->file('resim')->store('ilanlar', 'public');
             $ilan->update(['resim' => $resimYolu]);
        }

        return redirect()->route('dashboard')->with('success', 'İlan güncellendi!');
    }
}