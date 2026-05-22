<?php

namespace App\Http\Controllers;

use App\Models\SiteFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|max:200',
            'message' => 'required',
            'type' => 'required'
        ]);

        SiteFeedback::create([
            'user_id' => Auth::id(),
            'subject' => '[' . $request->type . '] ' . $request->subject,
            'message' => $request->message,
        ]);

        return redirect('/')->with('success', 'Mesajınız başarıyla iletildi, teşekkür ederiz!');
    }
}