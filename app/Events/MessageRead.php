<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // 🚀 DEĞİŞTİ: Artık kuyrukta beklemeyecek!
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageRead implements ShouldBroadcastNow // 🚀 DEĞİŞTİ
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $conversation_id;
    public int $reader_id;

    public function __construct(int $conversation_id, int $reader_id)
    {
        $this->conversation_id = $conversation_id;
        $this->reader_id = $reader_id;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.' . $this->conversation_id),
        ];
    }

    // 🚀 YENİ EKLENDİ: JavaScript kafası karışmasın diye olayın adını mühürlüyoruz
    public function broadcastAs(): string
    {
        return 'MessageRead';
    }
}