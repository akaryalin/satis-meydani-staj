<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage; 
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Report;
use App\Notifications\ListingSoldNotification; 
use App\Notifications\PriceDropNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Str;

class ListingController extends Controller
{
    /**
     * ==========================================================
     * 🚀 LİMİT KONTROL MOTORU
     * ==========================================================
     */
    private function checkListingLimit(User $user)
    {
        $currentListingCount = Listing::where('user_id', $user->id)
                                        ->whereIn('status', ['active', 'pending'])
                                        ->count();

        $limits = [
            'bireysel' => 3,     
            'bronz' => 50,       
            'gumus' => 250,      
            'altin' => 999999    
        ];

        $userLimit = $limits['bireysel']; 

        if ($user->account_type === 'corporate' && $user->subscription_status === 'active') {
            $ref = strtolower($user->iyzico_subscription_reference ?? '');
            
            if (str_contains($ref, 'bronz') || str_contains($ref, 'pkt_bronz')) {
                $userLimit = $limits['bronz'];
            } elseif (str_contains($ref, 'gumus') || str_contains($ref, 'pkt_gumus')) {
                $userLimit = $limits['gumus'];
            } elseif (str_contains($ref, 'altin') || str_contains($ref, 'pkt_altin')) {
                $userLimit = $limits['altin'];
            } else {
                $userLimit = 50; 
            }
        }

        return $currentListingCount < $userLimit;
    }

    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();
        $query = Listing::where('status', 'active');

        $sidebarBrands = collect();
        $sidebarModels = collect();
        $sidebarPaketler = collect(); 
        $secilenKategori = null;
        $categoryFeatures = collect(); 

        if ($request->filled('search')) {
            $kelime = $request->search;
            if (is_numeric($kelime) && $kelime > 100000) {
                $arananId = $kelime - 100000;
                $bulunanIlan = Listing::where('id', $arananId)->where('status', 'active')->first();
                if ($bulunanIlan instanceof Listing) {
                    return redirect()->route('listings.show', $bulunanIlan->slug);
                }
            }
            $query->where(function($q) use ($kelime) {
                $q->where('title', 'like', '%' . $kelime . '%')
                  ->orWhere('description', 'like', '%' . $kelime . '%');
            });
        }

        if ($request->filled('category')) {
            $kategoriSlug = $request->category;
            $secilenKategori = Category::where('slug', $kategoriSlug)->with('parent', 'subcategories')->first();
            if ($secilenKategori instanceof Category) {
                $categoryFeatures = DB::table('features')
                                    ->where('category_id', $secilenKategori->id)
                                    ->where('is_filterable', true)
                                    ->get();

                $kategoriIdleri = Category::where('parent_id', $secilenKategori->id)->pluck('id')->toArray();
                $kategoriIdleri[] = $secilenKategori->id; 
                
                if ($secilenKategori->subcategories->count() == 0) {
                    $sidebarBrands = Brand::whereHas('categories', function($q) use ($secilenKategori) {
                        $q->where('categories.id', $secilenKategori->id);
                    })->orderBy('name')->get()->unique('name');
                }
                $query->whereIn('category_id', $kategoriIdleri);
            }
        }

        if ($request->filled('brand')) {
            $secilenMarka = Brand::where('name', $request->brand)->first();
            if ($secilenMarka instanceof Brand) {
                $sidebarModels = BrandModel::where('brand_id', $secilenMarka->id)
                                    ->whereNull('parent_id')
                                    ->orderBy('name')
                                    ->get()
                                    ->unique('name');
            }
            $query->where('details->Marka', $request->brand);
        }

        if ($request->filled('model')) {
            $secilenMarka = Brand::where('name', $request->brand)->first();
            if ($secilenMarka instanceof Brand) {
                $anaModeller = BrandModel::where('brand_id', $secilenMarka->id)
                                    ->where('name', $request->model)
                                    ->whereNull('parent_id')
                                    ->pluck('id');
                                    
                if ($anaModeller->isNotEmpty()) {
                    $sidebarPaketler = BrandModel::whereIn('parent_id', $anaModeller)
                                        ->orderBy('name')
                                        ->get()
                                        ->unique('name');
                }
            }
            $query->where('details->Model', $request->model);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('features') && is_array($request->features)) {
            foreach ($request->features as $featureId => $featureValue) {
                $query->whereIn('id', function($subquery) use ($featureId, $featureValue) {
                    $subquery->select('listing_id')
                             ->from('listing_features')
                             ->where('feature_id', $featureId);

                    if (is_array($featureValue)) {
                        if (isset($featureValue['min']) && $featureValue['min'] !== null) {
                            $subquery->whereRaw('CAST(value AS SIGNED) >= ?', [$featureValue['min']]);
                        }
                        if (isset($featureValue['max']) && $featureValue['max'] !== null) {
                            $subquery->whereRaw('CAST(value AS SIGNED) <= ?', [$featureValue['max']]);
                        }
                        if (!isset($featureValue['min']) && !isset($featureValue['max'])) {
                            $subquery->whereIn('value', $featureValue);
                        }
                    }
                });
            }
        }

        $listings = $query->orderByDesc('is_showcase')->latest()->paginate(30);
        return view('welcome', compact('listings', 'categories', 'sidebarBrands', 'sidebarModels', 'secilenKategori', 'sidebarPaketler', 'categoryFeatures'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user instanceof User && !$this->checkListingLimit($user)) {
            if ($user->account_type === 'individual') {
                return redirect()->route('packages.index')->with('error', 'Bireysel hesaplar için 3 ilan limitini doldurdunuz. Daha fazla ilan vermek için kurumsal mağazaya geçiş yapın.');
            } else {
                return redirect()->route('packages.index')->with('error', 'Mağaza paketinizin ilan limitini doldurdunuz. İlan girmeye devam etmek için paketinizi yükseltin.');
            }
        }

        $categories = Category::whereNull('parent_id')->with('subcategories')->get();
        return view('listings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user instanceof User && !$this->checkListingLimit($user)) {
            return redirect()->route('packages.index')->with('error', 'İlan ekleme limitiniz dolmuştur.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'details'     => 'nullable|array', 
            'features'    => 'nullable|array', 
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:10240', 
            'images'      => 'max:10', 
        ]);

        $finalLocation = $request->location;

        if ($user instanceof User) {
            $boss = $user->getBoss();
            if ($user->isEmployee() && $boss && $boss->city) {
                $finalLocation = $boss->city;
            }
        }

        $listing = Listing::create([
            'user_id'     => Auth::id() ?? 0,
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'slug'        => Str::slug($request->title) . '-' . Str::random(5), 
            'description' => $request->description,
            'price'       => $request->price,
            'location'    => $finalLocation, 
            'details'     => $request->details,
            'status'      => 'pending',
            'image'       => null, 
        ]);

        if ($request->has('features') && is_array($request->features)) {
            $featuresData = [];
            foreach ($request->features as $featureId => $value) {
                if (!is_null($value) && $value !== '') {
                    $featuresData[] = [
                        'listing_id' => $listing->id,
                        'feature_id' => $featureId,
                        'value'      => is_array($value) ? json_encode($value) : $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            if (!empty($featuresData)) {
                DB::table('listing_features')->insert($featuresData);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $imageFile) {
                $imagePath = $imageFile->store('listings', 'public');
                
                if ($index === 0) {
                    $listing->update(['image' => $imagePath]);
                }

                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $imagePath,
                    'is_main'    => $index === 0 ? true : false,
                ]);
            }
        }

        return redirect('/')->with('success', 'Tebrikler! İlanınız alındı. Güvenlik ve kalite kontrolü için yönetici onayından geçtikten sonra yayına alınacaktır.');
    }

    public function show(string $identifier)
    {
        $listing = Listing::where('slug', $identifier)
                          ->orWhere('id', $identifier)
                          ->first();

        if (!$listing instanceof Listing) {
            abort(404, 'İlan bulunamadı.');
        }

        $listingFeatures = DB::table('listing_features')
            ->join('features', 'listing_features.feature_id', '=', 'features.id')
            ->where('listing_features.listing_id', $listing->id)
            ->select('features.name', 'listing_features.value')
            ->get();

        $similarListings = Listing::where('category_id', $listing->category_id)
                            ->where('id', '!=', $listing->id) 
                            ->where('status', 'active')       
                            ->inRandomOrder()                
                            ->take(4)                        
                            ->get();

        $recent = session()->get('recently_viewed') ?? [];

        if (($key = array_search($listing->id, $recent)) !== false) {
            unset($recent[$key]);
        }

        array_unshift($recent, $listing->id);
        $recent = array_slice($recent, 0, 4);
        session()->put('recently_viewed', $recent);

        return view('listings.show', compact('listing', 'similarListings', 'listingFeatures'));
    }

    public function myListings()
    {
        $user = Auth::user();
        $userIds = [];

        if ($user instanceof User) {
            $userIds = [$user->id];
            if ($user->isCorporate()) {
                $employeeIds = $user->employees()->pluck('id')->toArray();
                $userIds = array_merge($userIds, $employeeIds);
            }
        }

        $listings = Listing::whereIn('user_id', $userIds)
                    ->where('status', 'active')
                    ->withCount('favorites')
                    ->latest()
                    ->get();
                    
        return view('listings.my-listings', compact('listings'));
    }

    public function destroy(int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');
        
        $this->checkListingAccess($listing); 

        if ($listing->image) { 
            Storage::disk('public')->delete($listing->image); 
        }
        $listing->delete();
        
        return redirect()->back()->with('success', 'İlanınız başarıyla silindi.');
    }

    public function edit(int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');
        
        $this->checkListingAccess($listing); 
        
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();
        return view('listings.edit', compact('listing', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');

        $this->checkListingAccess($listing); 

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'required|numeric',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'details'     => 'nullable|array',
            'features'    => 'nullable|array', 
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:10240', 
        ]);

        $eskiFiyat = $listing->price;
        $eskiBaslik = $listing->title;
        $eskiKategoriId = $listing->category_id;

        similar_text(mb_strtolower($eskiBaslik, 'UTF-8'), mb_strtolower($request->title, 'UTF-8'), $benzerlikOrani);
        
        $supheliDegisiklik = false;
        
        if ($benzerlikOrani < 50) {
            $supheliDegisiklik = true;
        }

        if ($request->has('category_id') && $request->category_id != $eskiKategoriId) {
            $supheliDegisiklik = true;
        }

        $user = Auth::user();
        $finalLocation = $request->location;

        if ($user instanceof User) {
            $boss = $user->getBoss();
            if ($user->isEmployee() && $boss && $boss->city) {
                $finalLocation = $boss->city;
            }
        }

        $listing->update([
            'title'       => $request->title,
            'category_id' => $request->category_id ?? $listing->category_id,
            'description' => $request->description,
            'price'       => $request->price,
            'location'    => $finalLocation, 
            'details'     => $request->has('details') ? $request->details : $listing->details,
            'status'      => $supheliDegisiklik ? 'pending' : $listing->status, 
        ]); 

        if ($request->has('features') && is_array($request->features)) {
            DB::table('listing_features')->where('listing_id', $listing->id)->delete();
            
            $featuresData = [];
            foreach ($request->features as $featureId => $value) {
                if (!is_null($value) && $value !== '') {
                    $featuresData[] = [
                        'listing_id' => $listing->id,
                        'feature_id' => $featureId,
                        'value'      => is_array($value) ? json_encode($value) : $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            if (!empty($featuresData)) {
                DB::table('listing_features')->insert($featuresData);
            }
        }

        if ($request->price < $eskiFiyat) {
            $favorileyenler = Favorite::where('listing_id', $listing->id)->get();
            foreach ($favorileyenler as $favori) {
                if ($favori->user_id !== Auth::id()) {
                    $favoriKullanicisi = User::find($favori->user_id);
                    if ($favoriKullanicisi instanceof User) {
                        $favoriKullanicisi->notify(new PriceDropNotification($listing, $eskiFiyat, $request->price));
                    }
                }
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imagePath = $imageFile->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $imagePath,
                    'is_main'    => false, 
                ]);
            }
            $firstImage = $listing->images()->first();
            $listing->update(['image' => $firstImage ? $firstImage->image_path : null]);
        }

        if ($supheliDegisiklik) {
            return redirect()->route('listings.my')->with('success', 'İlanınızda köklü bir değişiklik yaptığınız tespit edildiği için, güvenlik gereği tekrar Zabıta (Yönetici) onayına gönderilmiştir.');
        }

        return redirect()->route('listings.my')->with('success', 'İlanınız başarıyla güncellendi!');
    }

    public function inactiveListings()
    {
        $user = Auth::user();
        $userIds = [];

        if ($user instanceof User) {
            $userIds = [$user->id];
            if ($user->isCorporate()) {
                $employeeIds = $user->employees()->pluck('id')->toArray();
                $userIds = array_merge($userIds, $employeeIds);
            }
        }

        $listings = Listing::whereIn('user_id', $userIds)->where('status', 'sold')->latest()->get();
        return view('listings.inactive-listings', compact('listings'));
    }

    public function toggleStatus(int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');

        $this->checkListingAccess($listing); 

        $listing->status = $listing->status === 'active' ? 'sold' : 'active';
        $listing->save();
        return redirect()->back()->with('success', 'İlan durumu güncellendi.');
    }

    public function markAsSold(int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');

        $this->checkListingAccess($listing); 

        $listing->status = 'sold';
        $listing->save();

        $favorileyenler = Favorite::where('listing_id', $listing->id)->get();
        foreach ($favorileyenler as $favori) {
            $favoriKullanicisi = User::find($favori->user_id);
            if ($favoriKullanicisi instanceof User) {
                $favoriKullanicisi->notify(new ListingSoldNotification($listing));
            }
        }

        return redirect()->back()->with('success', 'Tebrikler! İlanınız satıldı.');
    }

    public function deleteImage(int $imageId)
    {
        $image = ListingImage::find($imageId);
        if (!$image instanceof ListingImage) {
            return response()->json(['success' => false, 'message' => 'Resim bulunamadı.']);
        }

        $listing = $image->listing;
        if (!$listing instanceof Listing) {
            return response()->json(['success' => false, 'message' => 'İlan bulunamadı.']);
        }

        $isOwner = $listing->user_id === Auth::id();
        
        $isParent = false;
        $listingOwner = User::find($listing->user_id);
        if ($listingOwner instanceof User && $listingOwner->parent_id === Auth::id()) {
            $isParent = true;
        }

        if (!$isOwner && !$isParent) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.']);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true]);
    }
    
    public function activeCount()
    {
        $count = Listing::where('status', 'active')->count();
        return response()->json(['count' => $count]);
    }
    
    public function getFeatures(int $categoryId)
    {
        $features = DB::table('features')->where('category_id', $categoryId)->get();
        return response()->json($features);
    }
    
    public function getBrands(int $categoryId)
    {
        $category = Category::find($categoryId);
        if (!$category instanceof Category) {
            return response()->json([]);
        }

        $categoryIds = Category::where('parent_id', $category->id)->pluck('id')->toArray();
        $categoryIds[] = $category->id;
        
        if ($category->parent_id) {
            $categoryIds[] = $category->parent_id;
        }

        $brands = DB::table('brands')
            ->join('brand_category', 'brands.id', '=', 'brand_category.brand_id')
            ->whereIn('brand_category.category_id', $categoryIds)
            ->select('brands.*')
            ->orderBy('brands.name')
            ->get()
            ->unique('name')
            ->values();
            
        return response()->json($brands);
    }

    public function getModels(int $brandId)
    {
        $models = DB::table('brand_models')
            ->where('brand_id', $brandId)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get()
            ->unique('name')
            ->values();
            
        return response()->json($models);
    }

    public function getSubModels(int $parentId)
    {
        $parentModel = DB::table('brand_models')->where('id', $parentId)->first();
        
        if (!$parentModel) {
            return response()->json([]);
        }

        $allParentIds = DB::table('brand_models')
            ->where('name', $parentModel->name)
            ->where('brand_id', $parentModel->brand_id)
            ->whereNull('parent_id')
            ->pluck('id');

        $subModels = DB::table('brand_models')
            ->whereIn('parent_id', $allParentIds) 
            ->orderBy('name')
            ->get()
            ->unique('name')
            ->values();
            
        return response()->json($subModels);
    }
    
    public function makeShowcase(int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');

        $this->checkListingAccess($listing); 

        $listing->is_showcase = true;
        $listing->showcase_until = now()->addDays(7); 
        $listing->save();

        return redirect()->back()->with('success', 'Tebrikler! İlanınız başarıyla Meydanın Yıldızlarına eklendi ve vitrine çıktı.');
    }    

    public function report(\Illuminate\Http\Request $request, int $id)
    {
        $listing = Listing::find($id);
        if (!$listing instanceof Listing) abort(404, 'İlan bulunamadı.');

        $userId = Auth::id();

        $zatenSikayetEtti = Report::where('listing_id', $listing->id)
                                      ->where('user_id', $userId)
                                      ->exists();

        if (!$zatenSikayetEtti) {
            Report::create([
                'listing_id' => $listing->id,
                'user_id' => $userId,
                'reason' => 'Şüpheli İlan / Genel Şikayet'
            ]);
        }

        $sikayetSayisi = Report::where('listing_id', $listing->id)->count();

        if ($sikayetSayisi >= 5 && $listing->status === 'active') {
            $listing->status = 'pending';
            $listing->save();
        }

        return back()->with('success', 'İlan incelenmek üzere Zabıta (Admin) ekibimize bildirilmiştir.');
    }
    
    public function collection(\Illuminate\Http\Request $request)
    {
        $ilanIds = explode(',', $request->query('ilanlar'));
        
        $listings = Listing::whereIn('id', $ilanIds)
                        ->where('status', 'active')
                        ->get();

        return view('koleksiyon', compact('listings'));
    }

    private function checkListingAccess(Listing $listing)
    {
        $userId = Auth::id();
        if (!$userId) abort(403, 'Bu işlem için giriş yapmalısınız.');
        
        $isOwner = $listing->user_id === $userId;
        
        $isParent = false;
        $listingOwner = User::find($listing->user_id);
        
        if ($listingOwner instanceof User && $listingOwner->parent_id === $userId) {
            $isParent = true;
        }
        
        if ($isOwner || $isParent) {
            return true; 
        }
        
        abort(403, 'Bu ilana müdahale etme yetkiniz bulunmuyor.');
    }
}