<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',    
    ];

    /**
     * Relasi ke Profil Skincare (One-to-One)
     */
    public function beautyProfile()
    {
        return $this->hasOne(\App\Models\BeautyProfile::class);
    }

    /**
     * Relasi ke Pesanan E-commerce (One-to-Many)
     */
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    /**
     * Relasi ke Tiket Bantuan Helpdesk (One-to-Many)
     */
    public function tickets()
    {
        return $this->hasMany(\App\Models\Ticket::class);
    }
}