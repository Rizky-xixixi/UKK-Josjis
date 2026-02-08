<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeminjamanDetail extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_detail';
    protected $fillable = [
        'peminjaman_id',
        'inventaris_id',
        'jumlah',
        'status_barang'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }
}