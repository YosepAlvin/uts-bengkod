<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokter';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'nama',
        'spesialis',
        'poli_id',
        'user_id', // tambahkan jika ingin menghubungkan ke User
    ];

    // Relasi ke Poli
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
