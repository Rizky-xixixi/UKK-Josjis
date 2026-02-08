<?php
// app/Models/Lokasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokasi',
        'kode_ruangan',
        'keterangan'
    ];

    // HAPUS LINE INI! Ini penyebab N+1 query
    // protected $with = ['inventaris']; // ← HAPUS INI!

    // Relationship dengan Inventaris
    public function inventaris(): HasMany
    {
        return $this->hasMany(Inventaris::class, 'lokasi_id');
    }

    // Accessor untuk jumlah inventaris
    public function getJumlahInventarisAttribute(): int
    {
        return $this->inventaris()->count();
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nama_lokasi', 'like', '%' . $search . '%')
              ->orWhere('kode_ruangan', 'like', '%' . $search . '%')
              ->orWhere('keterangan', 'like', '%' . $search . '%');
        });
    }

    // Scope untuk dropdown yang optimal
    public function scopeForDropdown($query)
    {
        return $query->select('id', 'nama_lokasi', 'kode_ruangan')
            ->orderBy('nama_lokasi')
            ->get();
    }
}