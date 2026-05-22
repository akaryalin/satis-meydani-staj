<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 1. Tüm Kullanıcıları Listeleme
    public function index()
    {
        // Tüm kullanıcıları en son kayıt olandan başlayarak çekiyoruz
        $users = User::latest()->get();
        
        return view('admin.users.index', compact('users'));
    }

    // 2. Kullanıcıyı Sistemden Silme (Banlama)
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Güvenlik: Admin kendi kendini yanlışlıkla silemesin!
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kendi hesabını silemezsin patron!');
        }

        $user->delete();

        return back()->with('success', 'Kullanıcı sistemden başarıyla silindi!');
    }
    // ☑️ MAVİ TİK VERME / ALMA MOTORU
    public function toggleVerify($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->is_verified = !$user->is_verified; // Tikliyse kaldırır, değilse tik verir
        $user->save();

        return back()->with('success', 'Kullanıcı onay durumu (Mavi Tik) güncellendi!');
    }
}