<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// 🚀 KÜRESEL RADAR YETKİSİ (YENİ EKLENDİ)
// Sadece ID'si eşleşen kullanıcı kendi şahsi telsiz frekansını dinleyebilir
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Bizim sohbet odası yetki kuralımız:
Broadcast::channel('conversation.{id}', function ($user, $id) {
    $conversation = \App\Models\Conversation::find($id);
    
    // Eğer sohbet varsa ve bu kullanıcı o sohbetin alıcısı veya satıcısıysa girişine izin ver
    if ($conversation) {
        return (int) $user->id === (int) $conversation->sender_id || 
               (int) $user->id === (int) $conversation->receiver_id;
    }
    
    return false;
});

// Sitedeki online kullanıcıları takip edeceğimiz radar kanalı (Presence Channel)
Broadcast::channel('chat', function ($user) {
    if ($user) {
        return ['id' => $user->id, 'name' => $user->name];
    }
});