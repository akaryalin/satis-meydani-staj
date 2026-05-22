<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    // 1. Google'a yönlendirme
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect(); // stateless silindi!
    }

    // 2. Google'dan dönen veriyi işleme
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user(); // stateless silindi!
            
            $user = User::where('email', $googleUser->email)->orWhere('google_id', $googleUser->id)->first();

            if (!$user) {
                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password'  => Hash::make(Str::random(24)) 
                ]);
            } else {
                $user->update([
                    'google_id' => $googleUser->id,
                ]);
            }

            Auth::login($user);
            return redirect('/'); 

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Google ile giriş iptal edildi veya bir hata oluştu.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}