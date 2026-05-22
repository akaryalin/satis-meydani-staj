<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http; 
use Illuminate\Validation\Rules\Password; // 🚀 Şifre güvenlik kuralı eklendi

class AuthController extends Controller
{
    // 1. GİRİŞ SAYFASINI GÖSTER 
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. GİRİŞ İŞLEMİNİ KONTROL ET VE YAP (🚀 Beni Hatırla Eklendi)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Formdan gelen 'remember' kutucuğunun durumunu al (true/false)
        $remember = $request->has('remember');

        // attempt fonksiyonuna 2. parametre olarak remember değerini ver
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            // Adam "İlan Ver"e basıp buraya düştüyse, giriş yapınca direkt o sayfaya (intended) geri yolla!
            return redirect()->intended('/'); 
        }

        // Şifre yanlışsa Laravel'in standart hata yakalayıcısına mesaj gönder
        return back()->withErrors([
            'email' => 'E-posta veya şifre hatalı!',
        ])->onlyInput('email');
    }

    // 3. KAYIT SAYFASINI GÖSTER
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. YENİ ÜYE KAYDINI YAP (🚀 reCAPTCHA Korumalı + Zorunlu Şifre Kuralları)
    public function register(Request $request)
    {
        // Önce normal form kurallarını, reCAPTCHA'yı ve SIKI ŞİFRE kurallarını kontrol et
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'confirmed', // Şifre tekrarı (password_confirmation) zorunluluğu
                Password::min(8) // En az 8 karakter
                    ->letters()  // En az bir harf
                    ->mixedCase() // En az bir BÜYÜK ve bir küçük harf
                    ->numbers() // En az bir sayı
                    ->symbols() // En az bir özel karakter (@, !, $, % vb.)
            ],
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Lütfen robot olmadığınızı doğrulayın.',
            'password.confirmed' => 'Girdiğiniz şifreler birbiriyle uyuşmuyor.',
            'password.min' => 'Şifreniz en az 8 karakter olmalıdır.',
        ]);

        // 🚀 ZEKİ HAMLE: Google'a bağlanıp bu adamın gerçekten insan olup olmadığını soruyoruz
        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$recaptchaResponse->json('success')) {
            return back()->withErrors(['g-recaptcha-response' => 'Güvenlik doğrulaması (reCAPTCHA) başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.'])->withInput();
        }

        // Her şey temizse kullanıcıyı veritabanına kaydet
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 🚀 MAİLİ TETİKLEYEN SİHİRLİ KOD BURASI:
        event(new \Illuminate\Auth\Events\Registered($user));

        Auth::login($user);
        return redirect('/');
    }

    // 5. ÇIKIŞ YAP (GÜVENLİ)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}