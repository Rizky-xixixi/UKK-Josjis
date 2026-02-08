<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter filter
        $search = $request->input('search');
        $tipe = $request->input('tipe');
        $sort = $request->input('sort', 'created_at_desc');
        
        $query = Peminjam::query();

        // Search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('kode_peminjam', 'like', '%' . $search . '%')
                  ->orWhere('username', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Filter tipe
        if ($tipe && in_array($tipe, ['karyawan', 'kelas', 'lainnya'])) {
            $query->where('tipe', $tipe);
        }

        // Sorting
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('nama', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama', 'desc');
                break;
            case 'kode_asc':
                $query->orderBy('kode_peminjam', 'asc');
                break;
            case 'kode_desc':
                $query->orderBy('kode_peminjam', 'desc');
                break;
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Pagination
        $peminjam = $query->paginate(15)->withQueryString();

        // Count statistik
        $stats = [
            'total' => Peminjam::count(),
            'karyawan' => Peminjam::where('tipe', 'karyawan')->count(),
            'kelas' => Peminjam::where('tipe', 'kelas')->count(),
            'lainnya' => Peminjam::where('tipe', 'lainnya')->count(),
        ];

        return view('peminjam.index', compact('peminjam', 'stats'));
    }

    public function create()
    {
        return view('peminjam.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_peminjam' => 'required|string|max:20|unique:peminjam,kode_peminjam',
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:peminjam,username',
            'tipe' => 'required|in:karyawan,kelas,lainnya',
            'email' => 'nullable|email|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            Peminjam::create($request->all());
            
            return redirect()->route('peminjam.index')
                ->with('success', 'Data peminjam berhasil ditambahkan');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $peminjam = Peminjam::with([
            'peminjaman' => function($query) {
                $query->with(['detail' => function($q) {
                    $q->with(['inventaris' => function($q) {
                        $q->select('id', 'nama', 'kode_inventaris');
                    }]);
                }])
                ->orderBy('created_at', 'desc')
                ->limit(10);
            }
        ])->findOrFail($id);

        $totalPeminjaman = $peminjam->peminjaman()->count();
        $peminjamanAktif = $peminjam->peminjaman()->where('status', 'dipinjam')->count();

        return view('peminjam.show', compact('peminjam', 'totalPeminjaman', 'peminjamanAktif'));
    }

    public function edit($id)
    {
        $peminjam = Peminjam::findOrFail($id);
        return view('peminjam.edit', compact('peminjam'));
    }

    public function update(Request $request, $id)
    {
        $peminjam = Peminjam::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_peminjam' => 'required|string|max:20|unique:peminjam,kode_peminjam,' . $id,
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:peminjam,username,' . $id,
            'tipe' => 'required|in:karyawan,kelas,lainnya',
            'email' => 'nullable|email|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan validasi');
        }

        try {
            $peminjam->update($request->all());
            
            return redirect()->route('peminjam.show', $peminjam)
                ->with('success', 'Data peminjam berhasil diperbarui');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $peminjam = Peminjam::findOrFail($id);

        // Cek apakah ada peminjaman aktif
        $peminjamanAktif = $peminjam->peminjaman()->where('status', 'dipinjam')->exists();
        
        if ($peminjamanAktif) {
            return redirect()->route('peminjam.index')
                ->with('error', 'Tidak dapat menghapus peminjam yang masih memiliki peminjaman aktif');
        }

        try {
            $peminjam->delete();
            
            return redirect()->route('peminjam.index')
                ->with('success', 'Data peminjam berhasil dihapus');
                
        } catch (\Exception $e) {
            return redirect()->route('peminjam.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function getPeminjamJson(Request $request)
    {
        $search = $request->input('q');
        
        $peminjam = Peminjam::when($search, function($query) use ($search) {
                return $query->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('kode_peminjam', 'like', '%' . $search . '%');
            })
            ->select('id', 'kode_peminjam', 'nama', 'tipe')
            ->orderBy('nama')
            ->limit(20)
            ->get();

        return response()->json($peminjam);
    }
}