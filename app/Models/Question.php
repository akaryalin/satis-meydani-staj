<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['listing_id', 'user_id', 'question', 'answer'];

    // Soru bir kullanıcıya aittir
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Soru bir ilana aittir
    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }
}