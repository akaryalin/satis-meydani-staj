<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpamLog;
use Illuminate\Http\Request;

class SpamLogController extends Controller
{
    // Zabıta Paneli Ana Ekranı
    public function index()
    {
        // İncelenmemiş olanlar üstte kalacak şekilde tüm logları getiriyoruz
        $logs = SpamLog::with('user')
            ->orderBy('is_resolved', 'asc')
            ->latest()
            ->get();

        $unresolvedCount = SpamLog::where('is_resolved', false)->count();

        return view('admin.spam_logs', compact('logs', 'unresolvedCount'));
    }

    // Olayı "İncelendi/Kapatıldı" Olarak İşaretleme
    public function resolve(int $id)
    {
        $log = SpamLog::findOrFail($id);
        $log->update(['is_resolved' => true]);

        return back()->with('success', 'Kayıt başarıyla incelendi olarak işaretlendi.');
    }
}