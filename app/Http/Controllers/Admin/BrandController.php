<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Facades\DB; // Veritabanı ile doğrudan jilet gibi iletişim kurmak için

class BrandController extends Controller
{
    // 1. Markaları Listeleme ve Formu Gösterme Sayfası
    public function index()
    {
        // Veritabanındaki tüm markaları çekiyoruz (En son eklenen en üstte)
        $brands = Brand::latest()->get();
        
        return view('admin.brands.index', compact('brands'));
    }

    // 2. Yeni Marka Ekleme İşlemi (YENİ SİSTEM: category_id ile)
    public function store(Request $request)
    {
        // Güvenlik kontrolü
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer' // Eski category_slug bitti, gerçek ID geldi!
        ]);

        // Veritabanına doğrudan kaydet (Fillable hatası almamak için en güvenli yol)
        DB::table('brands')->insert([
            'name' => $request->name,
            'category_id' => $request->category_id,
            // 'created_at' => now(), // Eğer tablonuzda tarih tutuyorsanız başlarındaki // işaretini kaldırabilirsiniz
            // 'updated_at' => now(),
        ]);

        // Sayfayı yenile ve başarılı mesajı ver
        return back()->with('success', 'Marka doğru kategoriye başarıyla eklendi patron!');
    }

    // 3. Yeni Alt Model Ekleme İşlemi
    public function storeModel(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|integer',
            'name' => 'required|string|max:255'
        ]);

        // Modelin kendisini doğrudan veritabanına yazıyoruz
        DB::table('brand_models')->insert([
            'brand_id' => $request->brand_id,
            'name' => $request->name
        ]);

        return back()->with('success', 'Model başarıyla markaya bağlandı patron!');
    }

    // 4. MARKAYI SİL (Ve içindeki tüm modelleri de temizle)
    public function destroy($id)
    {
        // Önce bu markaya ait tüm modelleri veritabanından temizle (Sahipsiz kalmasınlar)
        DB::table('brand_models')->where('brand_id', $id)->delete();
        
        // Sonra markanın kendisini yok et
        DB::table('brands')->where('id', $id)->delete();
        
        return back()->with('success', 'Marka ve ona bağlı tüm modeller kalıcı olarak silindi!');
    }

    // 5. SADECE MODELİ SİL
    public function destroyModel($id)
    {
        // Sadece seçilen tek bir modeli sil
        DB::table('brand_models')->where('id', $id)->delete();
        
        return back()->with('success', 'Model başarıyla silindi!');
    }
}