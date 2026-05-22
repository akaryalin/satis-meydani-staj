<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryFeature;

class CategoryFeatureController extends Controller
{
    // 1. Seçilen Kategorinin Özelliklerini Listele ve Ekleme Formunu Göster
    public function index(int $id)
    {
        // Kategoriyi ve ona ait özellikleri getir
        $category = Category::with('features')->findOrFail($id);
        return view('admin.categories.features', compact('category'));
    }

    // 2. Kategoriye Yeni Özellik Ekle (Sihirli Kısım)
    public function store(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:255', // Örn: Vites Tipi
            'type' => 'required|in:text,number,select', // Kutu mu, sayı mı, açılır menü mü?
            'options' => 'nullable|string' // Örn: Manuel, Otomatik, Yarı Otomatik
        ]);

        // 🚀 EFSANE DETAY: Eğer adam "select" (Açılır Menü) seçmişse ve araya virgül koyarak seçenek yazmışsa, onu diziye (array) çevir!
        $optionsArray = null;
        if ($request->type === 'select' && $request->filled('options')) {
            // Virgülle ayrılan kelimeleri parçala ve etrafındaki boşlukları temizle
            $optionsArray = array_map('trim', explode(',', $request->options));
        }

        CategoryFeature::create([
            'category_id' => $id,
            'name' => $request->name,
            'type' => $request->type,
            'options' => $optionsArray, // JSON torbası olarak veritabanına gider
        ]);

        return back()->with('success', 'Harika! Kategoriye yeni bir özellik bağlandı.');
    }

    // 3. Özelliği Sil
    public function destroy(int $id)
    {
        CategoryFeature::findOrFail($id)->delete();
        return back()->with('success', 'Özellik sistemden kalıcı olarak silindi!');
    }
}