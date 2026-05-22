<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    // 1. Profil Sayfasını Göster
    public function edit()
    {
        $user = User::find(Auth::id());
        return view('profile', compact('user')); 
    }

    // 2. Kişisel ve Kurumsal Profil Bilgilerini Güncelleme Motoru
    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id, 
            'account_type' => 'required|in:individual,corporate',
            'company_name' => 'nullable|string|max:255',
            'tax_office' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:255',
            'company_type' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
        ], [
            'email.unique' => 'Bu e-posta adresi başka bir hesap tarafından kullanılıyor.'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->account_type = $request->account_type;

        // EĞER KURUMSAL SEÇİLDİYSE VE BİLGİLER GİRİLDİYSE:
        if ($request->account_type === 'corporate') {
            
            $user->company_name = $request->company_name;
            $user->tax_office = $request->tax_office;
            $user->tax_number = $request->tax_number;
            $user->company_type = $request->company_type;
            $user->company_phone = $request->company_phone;
            
            $user->save();

            // Abonelik yoksa yönlendir
            if ($user->subscription_status !== 'active') {
                return redirect()->back()->with('info', 'Kurumsal mağaza talebiniz alınmıştır. Mağazanızı aktifleştirmek için lütfen abonelik seçeneklerine göz atın.');
            }
            
        } else {
            // EĞER ADAM BİREYSELE DÖNDÜYSE: Ortam temizliği
            $user->company_name = null;
            $user->tax_office = null;
            $user->tax_number = null;
            $user->company_type = null;
            $user->company_phone = null;
            $user->save();
        }

        return redirect()->back()->with('success', 'Harika! Profil bilgilerin başarıyla güncellendi.');
    }
    
    // 3. Başka Bir Kullanıcının (Satıcının) Profilini Göster
    public function showSeller(int $id)
    {
        $seller = User::findOrFail($id);

        // SADECE AKTİF İLANLARI GETİR
        $listings = \App\Models\Listing::where('user_id', $id)
                        ->where('status', 'active') 
                        ->latest()
                        ->get();

        return view('satici', compact('seller', 'listings'));
    }

    // ==========================================
    // 🚀 ŞİFRE DEĞİŞTİRME MOTORU
    // ==========================================
    public function updatePassword(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required', 
                'string', 
                'min:8', 
                'regex:/[a-z]/', 
                'regex:/[A-Z]/', 
                'regex:/[0-9]/', 
                'regex:/[@$!%*?&.]/', 
                'confirmed' 
            ],
        ], [
            'new_password.regex' => 'Şifreniz büyük harf, küçük harf, rakam ve özel sembol içermelidir.',
            'new_password.confirmed' => 'Girdiğiniz yeni şifreler birbiriyle eşleşmiyor.',
            'current_password.required' => 'Mevcut şifrenizi girmek zorundasınız.'
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifrenizi yanlış girdiniz.']);
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Harika! Şifreniz yeni güvenlik standartlarına uygun olarak başarıyla güncellendi.');
    }

    // ==========================================
    // ❄️ HESAP DONDURMA İŞLEMİ
    // ==========================================
    public function freeze(\Illuminate\Http\Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        \App\Models\Listing::where('user_id', $user->id)->update(['status' => 'pending']);
        
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Hesabınız donduruldu ve aktif ilanlarınız yayından kaldırıldı. Tekrar giriş yaptığınızda hesabınız açılacaktır.');
    }

    // ==========================================
    // 💥 KVKK: HESAP KALICI SİLME İŞLEMİ
    // ==========================================
    public function destroy(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Hesabınızı silmek için girdiğiniz şifre hatalı.']);
        }

        $listings = \App\Models\Listing::where('user_id', $user->id)->get();
        foreach ($listings as $listing) {
            if ($listing->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->image);
            }
            $images = \App\Models\ListingImage::where('listing_id', $listing->id)->get();
            foreach ($images as $img) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($img->image_path);
            }
        }

        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect('/')->with('success', 'KVKK kapsamında hesabınız ve tüm verileriniz sistemlerimizden kalıcı olarak silinmiştir.');
    }
}