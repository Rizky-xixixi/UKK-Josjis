<?php

namespace App\Http\Controllers;

use App\Models\TransaksiStok;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TransaksiStokController extends Controller
{
    public function index(Request $request)
    {
        $query = TransaksiStok::with([
            'inventaris' => function($q) {
                $q->select('id', 'nama', 'kode_inventaris');
            },
            'user' => function($q) {
                $q->select('id', 'name');
            }
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('keterangan', 'like', '%' . $search . '%')
                  ->orWhereHas('inventaris', function($q) use ($search) {
                      $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('kode_inventaris', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->input('jenis'));
        }

        // Filter tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->input('tanggal_mulai'));
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->input('tanggal_selesai'));
        }

        // Filter inventaris
        if ($request->filled('inventaris_id')) {
            $query->where('inventaris_id', $request->input('inventaris_id'));
        }

        // Sorting
        $sort = $request->input('sort', 'created_at_desc');
        switch ($sort) {
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            case 'jumlah_asc':
                $query->orderBy('jumlah', 'asc');
                break;
            case 'jumlah_desc':
                $query->orderBy('jumlah', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Pagination
        $transaksi = $query->paginate(20)->withQueryString();

        // Statistik
        $statistik = [
            'total_masuk' => TransaksiStok::where('jenis', 'masuk')->sum('jumlah'),
            'total_keluar' => TransaksiStok::where('jenis', 'keluar')->sum('jumlah'),
            'total_transaksi' => TransaksiStok::count(),
        ];

        // Data untuk dropdown
        $inventarisList = Inventaris::select('id', 'nama', 'kode_inventaris')
            ->orderBy('nama')
            ->get();

        return view('transaksi-stok.index', compact('transaksi', 'statistik', 'inventarisList'));
    }

    public function create()
    {
        $inventarisList = Inventaris::select('id', 'nama', 'kode_inventaris', 'stok')
            ->orderBy('nama')
            ->get();

        return view('transaksi-stok.create', compact('inventarisList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventaris_id' => 'required|exists:inventaris,id',
            'jenis' => 'required|in:masuk,keluar,penyesuaian',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'required|string|max:500',
            'tanggal_transaksi' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            $inventaris = Inventaris::findOrFail($request->inventaris_id);

            // Validasi stok untuk transaksi keluar
            if ($request->jenis == 'keluar' && $inventaris->stok < $request->jumlah) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $inventaris->stok);
            }

            // Buat transaksi
            $transaksi = TransaksiStok::create([
                'inventaris_id' => $request->inventaris_id,
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'user_id' => Auth::id(),
                'created_at' => $request->tanggal_transaksi,
            ]);

            // Update stok inventaris
            if ($request->jenis == 'masuk') {
                $inventaris->increment('stok', $request->jumlah);
            } elseif ($request->jenis == 'keluar') {
                $inventaris->decrement('stok', $request->jumlah);
            }

            return redirect()->route('transaksi-stok.show', $transaksi)
                ->with('success', 'Transaksi stok berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaksi = TransaksiStok::with([
            'inventaris' => function($q) {
                $q->select('id', 'nama', 'kode_inventaris');
            },
            'user' => function($q) {
                $q->select('id', 'name', 'email');
            }
        ])->findOrFail($id);

        return view('transaksi-stok.show', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = TransaksiStok::findOrFail($id);
        $inventarisList = Inventaris::select('id', 'nama', 'kode_inventaris')
            ->orderBy('nama')
            ->get();

        return view('transaksi-stok.edit', compact('transaksi', 'inventarisList'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = TransaksiStok::with('inventaris')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'jenis' => 'required|in:masuk,keluar,penyesuaian',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'required|string|max:500',
            'tanggal_transaksi' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            // Kembalikan stok lama
            $inventaris = $transaksi->inventaris;
            if ($transaksi->jenis == 'masuk') {
                $inventaris->decrement('stok', $transaksi->jumlah);
            } elseif ($transaksi->jenis == 'keluar') {
                $inventaris->increment('stok', $transaksi->jumlah);
            }

            // Validasi stok untuk transaksi baru
            if ($request->jenis == 'keluar' && $inventaris->stok < $request->jumlah) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $inventaris->stok);
            }

            // Update transaksi
            $transaksi->update([
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'created_at' => $request->tanggal_transaksi,
            ]);

            // Update stok baru
            if ($request->jenis == 'masuk') {
                $inventaris->increment('stok', $request->jumlah);
            } elseif ($request->jenis == 'keluar') {
                $inventaris->decrement('stok', $request->jumlah);
            }

            return redirect()->route('transaksi-stok.show', $transaksi)
                ->with('success', 'Transaksi stok berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $transaksi = TransaksiStok::with('inventaris')->findOrFail($id);

        try {
            // Kembalikan stok
            $inventaris = $transaksi->inventaris;
            if ($transaksi->jenis == 'masuk') {
                $inventaris->decrement('stok', $transaksi->jumlah);
            } elseif ($transaksi->jenis == 'keluar') {
                $inventaris->increment('stok', $transaksi->jumlah);
            }

            $transaksi->delete();

            return redirect()->route('transaksi-stok.index')
                ->with('success', 'Transaksi stok berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->route('transaksi-stok.index')
                ->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}