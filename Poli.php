<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'poli'; // <-- beri tahu Eloquent tabel yang benar
    protected $fillable = ['nama', 'lokasi'];
}

