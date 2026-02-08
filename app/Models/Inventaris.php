<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Inventaris extends Model
{
    use HasFactory;

    protected $with = ['subKategori.kategori', 'lokasi'];

    protected $fillable = [
        'nama',
        'kode_inventaris',
        'tanggal_pembelian',
        'keterangan',
        'gambar',
        'subkategori_id',
        'stok',
        'lokasi_id'
    ];

    // PERBAIKAN: Tambah casting untuk tanggal
    protected $casts = [
        'tanggal_pembelian' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['gambar_url', 'gambar_thumbnail'];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->tanggal_ditambahkan = now();
        });

        static::deleting(function ($model) {
            if ($model->gambar) {
                Storage::disk('public')->delete('inventaris/' . $model->gambar);
            }
        });
    }

    // Accessors
    public function getTanggalPembelianFormattedAttribute()
    {
        return $this->tanggal_pembelian ? $this->tanggal_pembelian->format('d/m/Y') : '-';
    }

    public function getTanggalDitambahkanFormattedAttribute()
    {
        return $this->created_at 
            ? $this->created_at->setTimezone('Asia/Jakarta')->isoFormat('dddd, D MMMM YYYY HH:mm:ss') . ' WIB'
            : '-';
    }

    public function getTanggalDitambahkanShortAttribute()
    {
        return $this->created_at ? $this->created_at->format('d/m/Y') : '-';
    }

    // Accessor untuk URL gambar
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/inventaris/' . $this->gambar);
        }
        return asset('images/default-inventory.png');
    }

    // Accessor untuk thumbnail gambar
    public function getGambarThumbnailAttribute()
    {
        if ($this->gambar) {
            return asset('storage/inventaris/thumbnails/' . $this->gambar);
        }
        return asset('images/default-inventory-thumb.png');
    }

    // Relationships
    public function subKategori()
    {
        return $this->belongsTo(SubKategori::class, 'subkategori_id');
    }

    public function scopeWithFullRelations($query)
    {
        return $query->with(['subKategori' => function ($q) {
            $q->with('kategori');
        }]);
    }
}