<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // Kırmızı çizgileri çözen Facade
use App\Notifications\QuestionNotification; // URL'li bildirim sınıfımız

class QuestionController extends Controller
{
    // 📝 ALICI SORU SORDUĞUNDA ÇALIŞACAK MOTOR
    public function store(Request $request, int $listingId) // 🚀 BURAYA 'int' EKLENDİ
    {
        $request->validate([
            'question' => 'required|string|max:500'
        ]);

        $listing = Listing::findOrFail($listingId);

        Question::create([
            'listing_id' => $listingId,
            'user_id' => Auth::id(), // auth()->id() yerine Auth::id() kullandık
            'question' => $request->question
        ]);

        // 🔔 BİLDİRİM VE LİNK: Satıcıyı bul, ilanın linkiyle beraber bildirimi yolla
        $seller = User::find($listing->user_id);
        if ($seller) {
            $url = route('listings.show', $listing->slug ?? $listing->id); // İlanın linkini oluşturuyoruz
            $seller->notify(new QuestionNotification("💬 '" . $listing->title . "' ilanınıza yeni bir soru geldi!", $url));
        }

        return back()->with('success', 'Sorunuz satıcıya iletildi!');
    }

    // 💬 SATICI CEVAP VERDİĞİNDE ÇALIŞACAK MOTOR
    public function reply(Request $request, int $questionId) // 🚀 BURAYA DA 'int' EKLENDİ
    {
        $request->validate([
            'answer' => 'required|string|max:500'
        ]);

        $question = Question::findOrFail($questionId);

        // Güvenlik: Sadece ilanın gerçek sahibi cevap verebilir!
        if (Auth::id() !== $question->listing->user_id) {
            abort(403, 'Bu soruya sadece ilanın sahibi cevap verebilir.');
        }

        $question->update([
            'answer' => $request->answer
        ]);

        // 🔔 BİLDİRİM VE LİNK: Soruyu soranı bul, ilanın linkiyle beraber bildirimi yolla
        $asker = User::find($question->user_id);
        if ($asker) {
            $url = route('listings.show', $question->listing->slug ?? $question->listing->id); // İlanın linkini oluşturuyoruz
            $asker->notify(new QuestionNotification("✅ '" . $question->listing->title . "' ilanındaki sorunuza satıcı cevap verdi!", $url));
        }

        return back()->with('success', 'Cevabınız başarıyla yayınlandı!');
    }
}