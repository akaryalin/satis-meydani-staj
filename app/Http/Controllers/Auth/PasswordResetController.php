<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class PasswordResetController extends Controller
{
    // 1. Mail İsteme Sayfasını Göster
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Sıfırlama Linkini Maile Gönder
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Bu e-posta adresi sistemimizde kayıtlı değil.'
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
                    ? back()->with('success', 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.')
                    : back()->withErrors(['email' => 'Mail gönderilirken bir hata oluştu.']);
    }

    // 3. Linke Tıklanınca Açılacak "Yeni Şifre Belirleme" Sayfası (🚀 UYARI BURADA ÇÖZÜLDÜ)
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token, 
            'email' => $request->email
        ]);
    }

    // 4. Yeni Şifreyi Kaydetme (Sıkı Güvenlik Kurallı)
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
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
            'password.regex' => 'Şifreniz büyük harf, küçük harf, rakam ve özel sembol içermelidir.',
            'password.confirmed' => 'Girdiğiniz şifreler birbiriyle eşleşmiyor.',
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->password = Hash::make($password);
            $user->setRememberToken(Str::random(60));
            $user->save();
            
            // Şifresi değişince otomatik giriş yaptırıyoruz
            \Illuminate\Support\Facades\Auth::login($user);
        });

        return $status === Password::PASSWORD_RESET
                    ? redirect('/')->with('success', 'Tebrikler! Şifreniz başarıyla güncellendi ve giriş yaptınız.')
                    : back()->withErrors(['email' => 'Şifre sıfırlama işlemi başarısız. Linkin süresi dolmuş olabilir.']);
    }
}