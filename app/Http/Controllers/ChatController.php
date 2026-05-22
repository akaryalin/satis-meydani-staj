<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Listing;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Events\MessageEdited;
use App\Events\MessageDeleted;

class ChatController extends Controller
{
    public function start(Listing $listing)
    {
        $userId = Auth::id();

        if ($listing->user_id === $userId) {
            return back()->with('error', 'Kendi ilanınıza mesaj gönderemezsiniz.');
        }

        $conversation = Conversation::where('listing_id', $listing->id)
            ->where(function ($query) use ($userId, $listing) {
                $query->where('sender_id', $userId)->where('receiver_id', $listing->user_id);
            })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'listing_id' => $listing->id,
                'sender_id' => $userId,
                'receiver_id' => $listing->user_id,
            ]);
        }

        return redirect()->route('chat.show', $conversation->id);
    }

    public function index()
    {
        $user = Auth::user();
        
        $conversations = $this->getAccessibleConversations($user);

        return view('chat.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $user = Auth::user();

        if (!$this->checkConversationAccess($conversation, $user)) {
            abort(403, 'Bu mesaja erişim yetkiniz yok.');
        }

        $conversations = $this->getAccessibleConversations($user);
        $teamIds = $this->getTeamIds($user);

        $okunmayanMesajSayisi = $conversation->messages()
            ->whereNotIn('user_id', $teamIds)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($okunmayanMesajSayisi > 0) {
            broadcast(new MessageRead($conversation->id, $user->id))->toOthers();
        }

        $starredIds = \Illuminate\Support\Facades\DB::table('starred_messages')
            ->where('user_id', $user->id)
            ->pluck('message_id')
            ->toArray();

        $sonMesajlar = $conversation->messages()
            ->with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        $conversation->setRelation('messages', $sonMesajlar);

        return view('chat.index', [
            'conversations' => $conversations,
            'activeConversation' => $conversation,
            'starredIds' => $starredIds 
        ]);
    }

    public function store(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        if (!$this->checkConversationAccess($conversation, $user)) {
            abort(403);
        }

        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $teamIds = $this->getTeamIds($user);

        if (in_array($conversation->sender_id, $teamIds) && !in_array($conversation->receiver_id, $teamIds)) {
            $receiverId = $conversation->receiver_id;
        } elseif (!in_array($conversation->sender_id, $teamIds) && in_array($conversation->receiver_id, $teamIds)) {
            $receiverId = $conversation->sender_id;
        } else {
            $receiverId = ($conversation->sender_id === $user->id) ? $conversation->receiver_id : $conversation->sender_id;
        }

        $yeniMesaj = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
            'body' => $request->body,
            'is_read' => false,
        ]);

        $sonMesaj = $conversation->messages()
            ->where('id', '!=', $yeniMesaj->id)
            ->latest()
            ->first();

        if ($sonMesaj && !in_array($sonMesaj->user_id, $teamIds)) {
            $farkDakika = \Carbon\Carbon::parse($sonMesaj->created_at)->diffInMinutes($yeniMesaj->created_at);
            
            if ($user->average_response_time == 0 || is_null($user->average_response_time)) {
                $yeniOrtalama = $farkDakika;
            } else {
                $yeniOrtalama = ($user->average_response_time * 0.8) + ($farkDakika * 0.2);
            }

            $user->update([
                'average_response_time' => (int) round($yeniOrtalama)
            ]);
        }

        $conversation->touch();

        broadcast(new MessageSent($yeniMesaj, $receiverId))->toOthers();

        if ($request->expectsJson()) {
            return response()->json($yeniMesaj);
        }

        return back();
    }

    public function markAsRead(Conversation $conversation)
    {
        $user = Auth::user();
        $teamIds = $this->getTeamIds($user);

        $conversation->messages()
            ->whereNotIn('user_id', $teamIds)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        broadcast(new MessageRead($conversation->id, $user->id));

        return response()->json(['success' => true]);
    }

    public function update(Request $request, Message $message)
    {
        $user = Auth::user();
        $teamIds = $this->getTeamIds($user);

        if (!in_array($message->user_id, $teamIds) || $message->is_deleted) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem.'], 403);
        }

        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $message->update([
            'body' => $request->body,
            'is_edited' => true,
        ]);

        broadcast(new MessageEdited($message))->toOthers();

        return response()->json(['success' => true]);
    }

    public function destroy(Message $message)
    {
        $user = Auth::user();
        $teamIds = $this->getTeamIds($user);

        if (!in_array($message->user_id, $teamIds) || $message->is_deleted) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem.'], 403);
        }

        $message->update([
            'is_deleted' => true,
        ]);

        broadcast(new MessageDeleted($message->id, $message->conversation_id))->toOthers();

        return response()->json(['success' => true]);
    }

    public function blockUser(int $userId)
    {
        $blockerId = Auth::id();

        $mevcutEngel = \App\Models\Block::where('blocker_id', $blockerId)
                                        ->where('blocked_id', $userId)
                                        ->first();

        if ($mevcutEngel) {
            $mevcutEngel->delete(); 
            return response()->json(['success' => true, 'status' => 'unblocked']);
        }

        \App\Models\Block::create([
            'blocker_id' => $blockerId,
            'blocked_id' => $userId
        ]);

        return response()->json(['success' => true, 'status' => 'blocked']);
    }

    public function reportUser(Request $request, int $userId)
    {
        try {
            $request->validate(['reason' => 'required|string|max:1000']);
            $reporter = \App\Models\User::find(\Illuminate\Support\Facades\Auth::id());

            \App\Models\Report::create([
                'reporter_id' => $reporter->id,
                'reported_id' => $userId,
                'user_id' => $reporter->id,
                'reason' => $request->reason,
            ]);

            if ($reporter && class_exists(\App\Notifications\SystemAnnouncement::class)) {
                $reporter->notify(new \App\Notifications\SystemAnnouncement(
                    'Şikayetiniz Alındı', 
                    'Kullanıcı hakkındaki ihbarınız yöneticilerimize başarıyla iletildi.', 
                    '🛡️'
                ));
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'error_message' => $e->getMessage()
            ], 200); 
        }
    }

    public function toggleStar(int $messageId)
    {
        $userId = Auth::id();

        $existingStar = DB::table('starred_messages')
            ->where('user_id', $userId)
            ->where('message_id', $messageId)
            ->first();

        if ($existingStar) {
            DB::table('starred_messages')
                ->where('id', $existingStar->id)
                ->delete();

            return response()->json(['success' => true, 'status' => 'unstarred']);
        } else {
            DB::table('starred_messages')->insert([
                'user_id' => $userId,
                'message_id' => $messageId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'status' => 'starred']);
        }
    }

    public function loadMoreMessages(Conversation $conversation, Request $request)
    {
        $user = Auth::user();

        if (!$this->checkConversationAccess($conversation, $user)) {
            return response()->json(['error' => 'Yetkisiz erişim'], 403);
        }

        $offset = $request->get('offset', 0);
        $limit = 50;

        $eskiMesajlar = $conversation->messages()
            ->latest()
            ->skip($offset)
            ->take($limit)
            ->get()
            ->reverse()
            ->values();

        $starredIds = \Illuminate\Support\Facades\DB::table('starred_messages')
            ->where('user_id', $user->id)
            ->pluck('message_id')
            ->toArray();

        return response()->json([
            'messages' => $eskiMesajlar,
            'starredIds' => $starredIds
        ]);
    }

    private function getTeamIds(User $user)
    {
        $userIds = [$user->id];
        if ($user->isCorporate()) {
            $employeeIds = $user->employees()->pluck('id')->toArray();
            $userIds = array_merge($userIds, $employeeIds);
        }
        return $userIds;
    }

    private function getAccessibleConversations(User $user)
    {
        $teamIds = $this->getTeamIds($user);

        return Conversation::whereIn('sender_id', $teamIds)
            ->orWhereIn('receiver_id', $teamIds)
            ->with(['messages', 'listing', 'sender', 'receiver'])
            ->orderByDesc('updated_at')
            ->get();
    }

    private function checkConversationAccess(Conversation $conversation, User $user)
    {
        $teamIds = $this->getTeamIds($user);

        if (in_array($conversation->sender_id, $teamIds) || in_array($conversation->receiver_id, $teamIds)) {
            return true;
        }
        return false;
    }
    public function starred()
{
    // 1. starred_messages tablosundan giriş yapan kullanıcının yıldızladığı mesaj ID'lerini çekiyoruz
    $starredMessageIds = \Illuminate\Support\Facades\DB::table('starred_messages')
        ->where('user_id', auth()->id()) // Eğer tablonuzda kullanıcı sütunu farklıysa (örn: user_id yerine farklı bir isimse) burayı düzenleyebilirsin
        ->pluck('message_id'); // Mesaj ID'lerini dizi olarak alıyoruz

    // 2. Bu ID'lere sahip olan mesajları messages tablosundan getiriyoruz
    $starredMessages = \App\Models\Message::whereIn('id', $starredMessageIds)
        ->latest()
        ->get();

    // 3. Veriyi arayüze gönderiyoruz
    return view('chat.starred', compact('starredMessages'));
}
}