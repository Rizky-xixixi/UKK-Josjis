<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Peminjam;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'peminjam' => function($q) {
                $q->select('id', 'nama', 'kode_peminjam', 'tipe');
            },
            'detail' => function($q) {
                $q->with(['inventaris' => function($q) {
                    $q->select('id', 'nama', 'kode_inventaris');
                }]);
            },
            'user' => function($q) {
                $q->select('id', 'name');
            },
            'userPengembalian' => function($q) {
                $q->select('id', 'name');
            }
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('kode_peminjaman', 'like', '%' . $search . '%')
                  ->orWhereHas('peminjam', function($q) use ($search) {
                      $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('kode_peminjam', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('detail.inventaris', function($q) use ($search) {
                      $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('kode_inventaris', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter terlambat
        if ($request->filled('terlambat') && $request->input('terlambat') == '1') {
            $query->where('terlambat', true);
        }

        // Filter tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_dipinjam', '>=', $request->input('tanggal_mulai'));
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_dipinjam', '<=', $request->input('tanggal_selesai'));
        }

        // Filter peminjam
        if ($request->filled('peminjam_id')) {
            $query->where('peminjam_id', $request->input('peminjam_id'));
        }

        // Sorting
        $sort = $request->input('sort', 'created_at_desc');
        switch ($sort) {
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            case 'tanggal_pinjam_asc':
                $query->orderBy('tanggal_dipinjam', 'asc');
                break;
            case 'tanggal_pinjam_desc':
                $query->orderBy('tanggal_dipinjam', 'desc');
                break;
            case 'status_asc':
                $query->orderBy('status', 'asc');
                break;
            case 'status_desc':
                $query->orderBy('status', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Pagination
        $peminjaman = $query->paginate(20)->withQueryString();

        // Statistik
        $statistik = [
            'total' => Peminjaman::count(),
            'dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
            'terlambat' => Peminjaman::where('terlambat', true)->count(),
        ];

        // Data untuk filter
        $peminjamList = Peminjam::select('id', 'nama', 'kode_peminjam')->get();
        $statuses = [
            'dipinjam' => 'Dipinjam',
            'dikembalikan' => 'Dikembalikan',
            'rusak' => 'Rusak',
            'hilang' => 'Hilang'
        ];

        return view('peminjaman.index', compact('peminjaman', 'statistik', 'peminjamList', 'statuses'));
    }

    public function create()
    {
        $peminjamList = Peminjam::select('id', 'nama', 'kode_peminjam', 'tipe')
            ->orderBy('nama')
            ->get();

        $inventarisList = Inventaris::select('id', 'nama', 'kode_inventaris', 'stok')
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        // Set waktu default WIB
        $now = Carbon::now('Asia/Jakarta');

        return view('peminjaman.create', compact('peminjamList', 'inventarisList', 'now'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peminjam_id' => 'required|exists:peminjam,id',
            'inventaris_id' => 'required|array|min:1',
            'inventaris_id.*' => 'exists:inventaris,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'integer|min:1',
            'tanggal_dipinjam' => 'required|date',
            'waktu_dipinjam' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:500',
            'estimasi_pengembalian' => 'nullable|date|after_or_equal:tanggal_dipinjam',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            DB::beginTransaction();

            // Validasi stok untuk semua inventaris
            foreach ($request->inventaris_id as $index => $inventarisId) {
                $inventaris = Inventaris::findOrFail($inventarisId);
                $jumlah = $request->jumlah[$index];

                if ($inventaris->stok < $jumlah) {
                    throw new \Exception("Stok {$inventaris->nama} tidak mencukupi. Stok tersedia: " . $inventaris->stok);
                }
            }

            // Buat peminjaman
            $peminjaman = Peminjaman::create([
                'peminjam_id' => $request->peminjam_id,
                'tanggal_dipinjam' => $request->tanggal_dipinjam,
                'waktu_dipinjam' => $request->waktu_dipinjam,
                'catatan' => $request->catatan,
                'estimasi_pengembalian' => $request->estimasi_pengembalian,
                'status' => 'dipinjam',
                'user_id' => Auth::id(),
            ]);

            // Buat detail peminjaman dan kurangi stok
            foreach ($request->inventaris_id as $index => $inventarisId) {
                $inventaris = Inventaris::findOrFail($inventarisId);
                $jumlah = $request->jumlah[$index];

                // Buat detail
                $peminjaman->detail()->create([
                    'inventaris_id' => $inventarisId,
                    'jumlah' => $jumlah,
                    'status_barang' => 'baik'
                ]);

                // Kurangi stok
                $inventaris->decrement('stok', $jumlah);
            }

            DB::commit();

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', 'Peminjaman berhasil dibuat');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat peminjaman: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with([
            'peminjam' => function($q) {
                $q->select('id', 'nama', 'kode_peminjam', 'tipe', 'email', 'no_telepon');
            },
            'detail' => function($q) {
                $q->with(['inventaris' => function($q) {
                    $q->select('id', 'nama', 'kode_inventaris', 'gambar');
                }]);
            },
            'user' => function($q) {
                $q->select('id', 'name', 'email');
            },
            'userPengembalian' => function($q) {
                $q->select('id', 'name', 'email');
            }
        ])->findOrFail($id);

        // Hitung keterlambatan
        $terlambatInfo = $this->hitungKeterlambatan($peminjaman);

        return view('peminjaman.show', compact('peminjaman', 'terlambatInfo'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::with([
            'detail' => function($q) {
                $q->with(['inventaris' => function($q) {
                    $q->select('id', 'nama', 'kode_inventaris', 'stok');
                }]);
            }
        ])->findOrFail($id);

        // Validasi status
        if ($peminjaman->status != 'dipinjam') {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Hanya peminjaman dengan status "Dipinjam" yang dapat diedit');
        }

        $peminjamList = Peminjam::select('id', 'nama', 'kode_peminjam', 'tipe')
            ->orderBy('nama')
            ->get();

        $inventarisList = Inventaris::select('id', 'nama', 'kode_inventaris', 'stok')
            ->orderBy('nama')
            ->get();

        return view('peminjaman.edit', compact('peminjaman', 'peminjamList', 'inventarisList'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['detail'])->findOrFail($id);

        // Validasi status
        if ($peminjaman->status != 'dipinjam') {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Hanya peminjaman dengan status "Dipinjam" yang dapat diedit');
        }

        $validator = Validator::make($request->all(), [
            'peminjam_id' => 'required|exists:peminjam,id',
            'inventaris_id' => 'required|array|min:1',
            'inventaris_id.*' => 'exists:inventaris,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'integer|min:1',
            'tanggal_dipinjam' => 'required|date',
            'waktu_dipinjam' => 'required|date_format:H:i',
            'catatan' => 'nullable|string|max:500',
            'estimasi_pengembalian' => 'nullable|date|after_or_equal:tanggal_dipinjam',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            DB::beginTransaction();

            // Kembalikan stok dari detail lama
            foreach ($peminjaman->detail as $detail) {
                $inventaris = Inventaris::find($detail->inventaris_id);
                if ($inventaris) {
                    $inventaris->increment('stok', $detail->jumlah);
                }
            }

            // Hapus detail lama
            $peminjaman->detail()->delete();

            // Validasi stok untuk inventaris baru
            foreach ($request->inventaris_id as $index => $inventarisId) {
                $inventaris = Inventaris::findOrFail($inventarisId);
                $jumlah = $request->jumlah[$index];

                if ($inventaris->stok < $jumlah) {
                    throw new \Exception("Stok {$inventaris->nama} tidak mencukupi. Stok tersedia: " . $inventaris->stok);
                }
            }

            // Update data peminjaman
            $peminjaman->update([
                'peminjam_id' => $request->peminjam_id,
                'tanggal_dipinjam' => $request->tanggal_dipinjam,
                'waktu_dipinjam' => $request->waktu_dipinjam,
                'catatan' => $request->catatan,
                'estimasi_pengembalian' => $request->estimasi_pengembalian,
            ]);

            // Buat detail baru dan kurangi stok
            foreach ($request->inventaris_id as $index => $inventarisId) {
                $inventaris = Inventaris::findOrFail($inventarisId);
                $jumlah = $request->jumlah[$index];

                // Buat detail
                $peminjaman->detail()->create([
                    'inventaris_id' => $inventarisId,
                    'jumlah' => $jumlah,
                    'status_barang' => 'baik'
                ]);

                // Kurangi stok
                $inventaris->decrement('stok', $jumlah);
            }

            DB::commit();

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', 'Peminjaman berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui peminjaman: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::with(['detail'])->findOrFail($id);

        // Validasi status
        if ($peminjaman->status != 'dipinjam') {
            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('error', 'Hanya peminjaman dengan status "Dipinjam" yang dapat dihapus');
        }

        try {
            DB::beginTransaction();
            
            // Kembalikan stok
            foreach ($peminjaman->detail as $detail) {
                $inventaris = Inventaris::find($detail->inventaris_id);
                if ($inventaris) {
                    $inventaris->increment('stok', $detail->jumlah);
                }
            }
            
            // Hapus detail terlebih dahulu
            $peminjaman->detail()->delete();
            
            // Hapus peminjaman
            $peminjaman->delete();

            DB::commit();

            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('peminjaman.index')
                ->with('error', 'Gagal menghapus peminjaman: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['detail'])->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:dikembalikan,rusak,hilang',
            'catatan_pengembalian' => 'required|string|max:500',
            'tanggal_dikembalikan' => 'required|date',
            'waktu_dikembalikan' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            DB::beginTransaction();

            // Hitung keterlambatan
            $tanggalPinjam = Carbon::parse($peminjaman->tanggal_dipinjam . ' ' . $peminjaman->waktu_dipinjam);
            $tanggalKembali = Carbon::parse($request->tanggal_dikembalikan . ' ' . $request->waktu_dikembalikan);
            $batasWaktu = $tanggalPinjam->copy()->addHours(24);
            
            $terlambat = $tanggalKembali->greaterThan($batasWaktu);
            $durasiTerlambat = $terlambat ? $tanggalKembali->diffForHumans($batasWaktu, true) : null;

            // Update status peminjaman
            $peminjaman->update([
                'status' => $request->status,
                'catatan_pengembalian' => $request->catatan_pengembalian,
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'waktu_dikembalikan' => $request->waktu_dikembalikan,
                'terlambat' => $terlambat,
                'user_pengembalian_id' => Auth::id(),
            ]);

            // Jika status dikembalikan, kembalikan stok
            if ($request->status == 'dikembalikan') {
                foreach ($peminjaman->detail as $detail) {
                    $inventaris = Inventaris::find($detail->inventaris_id);
                    if ($inventaris) {
                        $inventaris->increment('stok', $detail->jumlah);
                    }
                }
            }

            DB::commit();

            $message = 'Status peminjaman berhasil diperbarui';
            if ($terlambat) {
                $message .= ' (Terlambat ' . $durasiTerlambat . ')';
            }

            return redirect()->route('peminjaman.show', $peminjaman)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    private function hitungKeterlambatan($peminjaman)
    {
        if ($peminjaman->status == 'dipinjam') {
            $tanggalPinjam = Carbon::parse($peminjaman->tanggal_dipinjam . ' ' . $peminjaman->waktu_dipinjam);
            $batasWaktu = $tanggalPinjam->copy()->addHours(24);
            $sekarang = Carbon::now('Asia/Jakarta');
            
            if ($sekarang->greaterThan($batasWaktu)) {
                return [
                    'terlambat' => true,
                    'durasi' => $sekarang->diffForHumans($batasWaktu, true),
                    'batas_waktu' => $batasWaktu->format('d/m/Y H:i'),
                ];
            }
            
            return [
                'terlambat' => false,
                'batas_waktu' => $batasWaktu->format('d/m/Y H:i'),
                'sisa_waktu' => $sekarang->diffForHumans($batasWaktu, true),
            ];
        }
        
        return null;
    }
}