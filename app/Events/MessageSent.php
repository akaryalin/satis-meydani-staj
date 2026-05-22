<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $message;
    public int $receiverId; // 🚀 YENİ: Alıcının ID'sini zorla istiyoruz!

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message, int $receiverId)
    {
        $this->message = $message;
        $this->receiverId = $receiverId; // Elden teslim aldık
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            // 1. Odanın içindeyken (aktif sohbette) anlık mesajlaşma için frekans
            new PrivateChannel('conversation.' . $this->message->conversation_id),
            
            // 2. KÜRESEL RADAR - Doğrudan elimizdeki ID'ye yayın yap!
            new PrivateChannel('user.' . $this->receiverId),
        ];
    }
}