<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $fillable = [
        'kode_peminjaman',
        'peminjam_id',
        'tanggal_dipinjam',
        'waktu_dipinjam',
        'tanggal_dikembalikan',
        'waktu_dikembalikan',
        'status',
        'terlambat',
        'catatan',
        'catatan_pengembalian',
        'user_id',
        'user_pengembalian_id'
    ];

    protected $casts = [
        'tanggal_dipinjam' => 'date',
        'tanggal_dikembalikan' => 'date',
        'terlambat' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->kode_peminjaman = 'PJM' . date('Ymd') . str_pad(Peminjaman::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    // Relationships
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function detail()
    {
        return $this->hasMany(PeminjamanDetail::class);
    }

    public function inventaris()
    {
        // Melalui detail
        return $this->belongsToMany(Inventaris::class, 'peminjaman_detail')
            ->withPivot('jumlah', 'status_barang')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userPengembalian()
    {
        return $this->belongsTo(User::class, 'user_pengembalian_id');
    }

    // Helper methods
    public function getTotalJumlahAttribute()
    {
        return $this->detail()->sum('jumlah');
    }

    public function cekKeterlambatan()
    {
        $tanggalPinjam = Carbon::parse($this->tanggal_dipinjam . ' ' . $this->waktu_dipinjam);
        $batasPengembalian = $tanggalPinjam->addHours(24);
        
        if ($this->status === 'dikembalikan' && $this->tanggal_dikembalikan && $this->waktu_dikembalikan) {
            $tanggalKembali = Carbon::parse($this->tanggal_dikembalikan . ' ' . $this->waktu_dikembalikan);
            return $tanggalKembali->greaterThan($batasPengembalian);
        }
        
        return false;
    }
}