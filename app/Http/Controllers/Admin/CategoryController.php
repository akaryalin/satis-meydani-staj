<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // 1. Kategorileri Listele (Hem ana hem alt kategoriler)
    public function index()
    {
        // Ana kategorileri ve onların altındaki çocukları (subcategories) beraber çekiyoruz
        $categories = Category::whereNull('parent_id')->with('subcategories')->latest()->get();
        
        // Formdaki açılır menü için sadece Ana Kategorileri çekiyoruz
        $mainCategories = Category::whereNull('parent_id')->get();
        
        return view('admin.categories.index', compact('categories', 'mainCategories'));
    }

    // 2. Yeni Kategori (Veya Alt Kategori) Ekle
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:categories,id' // 🚀 EKLENDİ: Hangi ana kategoriye ait?
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
            'parent_id' => $request->parent_id // 🚀 EKLENDİ: Veritabanına kaydet
        ]);

        return back()->with('success', 'Kategori/Alt Kategori başarıyla eklendi patron!');
    }

    // 3. Kategoriyi Sil
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Kategori sistemden tamamen silindi!');
    }
}