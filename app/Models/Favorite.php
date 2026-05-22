<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    // folder_id'yi buraya mutlaka eklemelisin!
    protected $fillable = ['user_id', 'listing_id', 'folder_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    // YENİ EKLENEN KLASÖR BAĞLANTISI
    public function folder()
    {
        return $this->belongsTo(FavoriteFolder::class, 'folder_id');
    }
}