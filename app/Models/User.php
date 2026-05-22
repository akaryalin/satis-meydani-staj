<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'phone',     
        'city',      
        'address',   
        'avatar',    
        
        // 🚀 KURUMSAL MAĞAZA VE ÜYELİK ALANLARI (TÜM İZİNLER AÇILDI)
        'account_type', 
        'company_name',
        'tax_office', 
        'tax_number',
        'company_type', 
        'company_phone', 
        'store_logo',
        'subscription_status', 
        'iyzico_subscription_reference', 
        'subscription_ends_at', 

        // 🚀 PATRON - ÇALIŞAN (ALT HESAP) ALANLARI
        'role',
        'parent_id',
        
        // Aktiflik Radarı
        'last_seen_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen_at' => 'datetime',
        ];
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // 🚀 KULLANICININ AÇTIĞI İLANLAR
    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    // 🚀 PATRONUN KENDİ ÇALIŞANLARI (Bir patronun birden fazla çalışanı olabilir)
    public function employees()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    // 🚀 ÇALIŞANIN KENDİ PATRONU (Bir çalışanın bir patronu olur)
    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    // ==========================================
    // 🧠 YARDIMCI KONTROL FONKSİYONLARI 
    // ==========================================

    public function isCorporate()
    {
        // 🚀 GÜVENLİK: Sadece hesabı kurumsal olan değil, aboneliği (ödemesi) de aktif olanlar kurumsaldır!
        return $this->account_type === 'corporate' && $this->subscription_status === 'active';
    }

    // Bu hesap bir personel (Çalışan) hesabı mı?
    public function isEmployee()
    {
        return $this->role === 'employee' && !is_null($this->parent_id);
    }

    // En kritik motor: İlanlarda mağaza adını göstermek için asıl kurumsal hesabı bulur
    // Eğer adam çalışansa patronunu döndürür, eğer zaten patronsa kendini döndürür.
    public function getBoss()
    {
        return $this->isEmployee() ? $this->parent : $this;
    }
}