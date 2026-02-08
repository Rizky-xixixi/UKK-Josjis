<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransaksiStok extends Model
{
    use HasFactory;

    protected $table = 'transaksi_stok';
    protected $fillable = [
        'inventaris_id',
        'jumlah',
        'jenis',
        'keterangan',
        'user_id'
    ];

    protected $casts = [
        'jenis' => 'string',
    ];

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}