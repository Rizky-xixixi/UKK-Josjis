<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategori extends Model
{
    use HasFactory;
    
    protected $table = 'subkategoris';
    
    protected $fillable = ['nama', 'kategori_id', 'keterangan'];
    
    // HAPUS protected $with = ['kategori']; // Ini bisa menyebabkan N+1

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function inventaris()
    {
        return $this->hasMany(Inventaris::class, 'subkategori_id');
    }

    // Scope untuk dropdown yang optimal
    public function scopeForDropdown($query)
    {
        return $query->select('id', 'nama', 'kategori_id')
            ->with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }])
            ->orderBy('nama');
    }
}