<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjam extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peminjam';
    protected $fillable = [
        'kode_peminjam',
        'nama',
        'username',
        'tipe',
        'email',
        'no_telepon',
        'alamat'
    ];

    protected $casts = [
        'tipe' => 'string',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}