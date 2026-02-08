<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'keterangan'];

    // Relationship dengan SubKategori
    public function subKategoris()
    {
        return $this->hasMany(SubKategori::class, 'kategori_id');
    }

    // Relationship dengan Inventaris melalui SubKategori
    public function inventaris()
    {
        return $this->hasManyThrough(
            Inventaris::class,
            SubKategori::class,
            'kategori_id',
            'subkategori_id',
            'id',
            'id'
        );
    }

    // Scope untuk dropdown optimal - PERBAIKAN
    public function scopeForDropdown($query)
    {
        return $query->select('id', 'nama')
            ->orderBy('nama');
    }

    // Scope untuk dengan count yang optimal
    public function scopeWithCounts($query)
    {
        return $query->withCount(['subKategoris']);
    }
}