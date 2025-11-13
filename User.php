<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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
        'role', // tambahkan role supaya bisa diisi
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
     * The attributes that should be cast.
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

    // -------------------------
    // Relasi ke dokter (jika user adalah dokter)
    public function dokter()
    {
        return $this->hasOne(Dokter::class, 'user_id');
    }

    // -------------------------
    // Helper role
    public function isDokter(): bool
    {
        return $this->role === 'dokter';
    }

    public function isApoteker(): bool
    {
        return $this->role === 'apoteker';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}



