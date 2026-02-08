<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        // Query dengan eager loading yang AMAN
        $query = Inventaris::with([
                'subKategori' => function($q) {
                    $q->select('id', 'nama', 'kategori_id')
                      ->with(['kategori' => function($q) {
                          $q->select('id', 'nama');
                      }]);
                }, 
                'lokasi' => function($q) {
                    $q->select('id', 'nama_lokasi', 'kode_ruangan');
                }
            ])
            ->orderBy('created_at', 'desc');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('kode_inventaris', 'like', '%' . $search . '%')
                ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // Filter sub kategori
        if ($request->has('sub_kategori_id') && $request->sub_kategori_id != '') {
            $query->where('subkategori_id', $request->sub_kategori_id);
        }

        // Filter lokasi
        if ($request->has('lokasi_id') && $request->lokasi_id != '') {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'terlama':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'nama_asc':
                    $query->orderBy('nama', 'asc');
                    break;
                case 'nama_desc':
                    $query->orderBy('nama', 'desc');
                    break;
                case 'pembelian_asc':
                    $query->orderBy('tanggal_pembelian', 'asc');
                    break;
                case 'pembelian_desc':
                    $query->orderBy('tanggal_pembelian', 'desc');
                    break;
                case 'lokasi_asc':
                    $query->orderBy('lokasi_id', 'asc');
                    break;
                case 'lokasi_desc':
                    $query->orderBy('lokasi_id', 'desc');
                    break;
                default: // terbaru
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        }

        // Pagination
        $inventaris = $query->paginate(10)->withQueryString();
        
        // TANPA CACHE - langsung query database
        $subKategoris = SubKategori::select('id', 'nama', 'kategori_id')
            ->with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }])
            ->orderBy('nama')
            ->get();
            
        $lokasis = Lokasi::select('id', 'nama_lokasi', 'kode_ruangan')
            ->orderBy('nama_lokasi')
            ->get();

        return view('inventaris.index', compact('inventaris', 'subKategoris', 'lokasis'));
    }

    public function create()
    {
        // TANPA CACHE - langsung query database
        $subKategoris = SubKategori::select('id', 'nama', 'kategori_id')
            ->with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }])
            ->whereNotNull('kategori_id')
            ->orderBy('nama')
            ->get()
            ->groupBy(function ($item) {
                return $item->kategori ? $item->kategori->nama : 'Tanpa Kategori';
            });

        $lokasis = Lokasi::select('id', 'nama_lokasi', 'kode_ruangan')
            ->orderBy('nama_lokasi')
            ->get();

        return view('inventaris.create', compact('subKategoris', 'lokasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_inventaris' => 'required|string|max:25|unique:inventaris',
            'tanggal_pembelian' => 'required|date',
            'keterangan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sub_kategori_id' => 'required|exists:subkategoris,id',
            'lokasi_id' => 'nullable|exists:lokasis,id'
        ]);

        $data = $request->except('gambar');
        
        if (isset($data['sub_kategori_id'])) {
            $data['subkategori_id'] = $data['sub_kategori_id'];
            unset($data['sub_kategori_id']);
        }

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $fileName = time() . '_' . $gambar->getClientOriginalName();
            
            $gambar->storeAs('public/inventaris', $fileName);
            $this->createThumbnail($gambar, $fileName);
            $data['gambar'] = $fileName;
        }

        Inventaris::create($data);

        return redirect()->route('inventaris.index')
            ->with('success', 'Inventaris berhasil ditambahkan');
    }

    public function show(Inventaris $inventari)
    {
        // Optimasi eager loading dengan peminjaman
        $inventari->load([
            'subKategori' => function($q) {
                $q->select('id', 'nama', 'kategori_id')
                  ->with(['kategori' => function($q) {
                      $q->select('id', 'nama');
                  }]);
            }, 
            'lokasi' => function($q) {
                $q->select('id', 'nama_lokasi', 'kode_ruangan');
            },
            'peminjamanDetail' => function($q) {
                $q->with(['peminjaman' => function($q) {
                    $q->select('id', 'kode_peminjaman', 'status', 'tanggal_dipinjam')
                      ->with(['peminjam' => function($q) {
                          $q->select('id', 'nama', 'kode_peminjam');
                      }]);
                }])->orderBy('created_at', 'desc')->limit(10);
            }
        ]);
        
        // Hitung jumlah sedang dipinjam
        $sedangDipinjam = PeminjamanDetail::where('inventaris_id', $inventari->id)
            ->whereHas('peminjaman', function($q) {
                $q->where('status', 'dipinjam');
            })->sum('jumlah');
        
        $inventari->sedang_dipinjam = $sedangDipinjam;
        
        return view('inventaris.show', compact('inventari'));
    }

    public function edit(Inventaris $inventari)
    {
        // TANPA CACHE
        $subKategoris = SubKategori::select('id', 'nama', 'kategori_id')
            ->with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }])
            ->whereNotNull('kategori_id')
            ->orderBy('nama')
            ->get()
            ->groupBy(function ($item) {
                return $item->kategori ? $item->kategori->nama : 'Tanpa Kategori';
            });

        $lokasis = Lokasi::select('id', 'nama_lokasi', 'kode_ruangan')
            ->orderBy('nama_lokasi')
            ->get();

        return view('inventaris.edit', compact('inventari', 'subKategoris', 'lokasis'));
    }

    public function update(Request $request, Inventaris $inventari)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_inventaris' => 'required|string|max:25|unique:inventaris,kode_inventaris,' . $inventari->id,
            'tanggal_pembelian' => 'required|date',
            'keterangan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sub_kategori_id' => 'required|exists:subkategoris,id',
            'lokasi_id' => 'nullable|exists:lokasis,id'
        ]);

        $data = $request->except('gambar');
        
        if (isset($data['sub_kategori_id'])) {
            $data['subkategori_id'] = $data['sub_kategori_id'];
            unset($data['sub_kategori_id']);
        }

        if ($request->hasFile('gambar')) {
            if ($inventari->gambar) {
                Storage::disk('public')->delete('inventaris/' . $inventari->gambar);
                Storage::disk('public')->delete('inventaris/thumbnails/' . $inventari->gambar);
            }

            $gambar = $request->file('gambar');
            $fileName = time() . '_' . $gambar->getClientOriginalName();
            
            $gambar->storeAs('public/inventaris', $fileName);
            $this->createThumbnail($gambar, $fileName);
            $data['gambar'] = $fileName;
        }

        $inventari->update($data);

        return redirect()->route('inventaris.index')
            ->with('success', 'Inventaris berhasil diperbarui');
    }

    public function destroy(Inventaris $inventari)
    {
        // Cek apakah ada peminjaman aktif
        $peminjamanAktif = PeminjamanDetail::where('inventaris_id', $inventari->id)
            ->whereHas('peminjaman', function($q) {
                $q->where('status', 'dipinjam');
            })->exists();
            
        if ($peminjamanAktif) {
            return redirect()->route('inventaris.index')
                ->with('error', 'Tidak dapat menghapus inventaris yang sedang dipinjam');
        }
        
        $inventari->delete();
        
        return redirect()->route('inventaris.index')
            ->with('success', 'Inventaris berhasil dihapus');
    }

    private function createThumbnail($gambar, $fileName)
    {
        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($gambar->getRealPath());
            $image->scale(width: 100, height: 100);
            
            $thumbnailPath = storage_path('app/public/inventaris/thumbnails');
            if (!file_exists($thumbnailPath)) {
                mkdir($thumbnailPath, 0755, true);
            }
            
            $image->save($thumbnailPath . '/' . $fileName, quality: 80);
        } catch (\Exception $e) {
            $gambar->storeAs('public/inventaris/thumbnails', $fileName);
        }
    }
}