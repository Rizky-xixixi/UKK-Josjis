<?php
// app/Http/Controllers/LokasiController.php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokasiController extends Controller
{
    // Menampilkan daftar lokasi
    public function index(Request $request)
    {
        $query = Lokasi::query()->withCount('inventaris');

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        // Sorting
        $sort = $request->get('sort', 'terbaru');
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('nama_lokasi', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama_lokasi', 'desc');
                break;
            case 'kode_asc':
                $query->orderBy('kode_ruangan', 'asc');
                break;
            case 'kode_desc':
                $query->orderBy('kode_ruangan', 'desc');
                break;
            case 'terlama':
                $query->orderBy('created_at', 'asc');
                break;
            default: // terbaru
                $query->orderBy('created_at', 'desc');
                break;
        }

        $lokasis = $query->paginate(15)->withQueryString();

        return view('lokasi.index', compact('lokasis'));
    }

    // Menampilkan form create
    public function create()
    {
        return view('lokasi.create');
    }

    // Menyimpan data baru (Route Model Binding tidak digunakan di sini)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kode_ruangan' => 'required|string|max:50|unique:lokasis,kode_ruangan',
            'keterangan' => 'nullable|string'
        ]);

        Lokasi::create($validated);

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Menampilkan detail (Route Model Binding)
    public function show(Lokasi $lokasi)
    {
        $lokasi->load(['inventaris' => function ($query) {
            $query->with(['subKategori.kategori'])
                  ->orderBy('nama');
        }]);

        return view('lokasi.show', compact('lokasi'));
    }

    // Menampilkan form edit (Route Model Binding)
    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    // Mengupdate data (Route Model Binding)
    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'kode_ruangan' => [
                'required',
                'string',
                'max:50',
                Rule::unique('lokasis')->ignore($lokasi->id)
            ],
            'keterangan' => 'nullable|string'
        ]);

        $lokasi->update($validated);

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    // Menghapus data (Route Model Binding)
    public function destroy(Lokasi $lokasi)
    {
        // Cek apakah lokasi memiliki inventaris
        if ($lokasi->inventaris()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus lokasi yang masih memiliki inventaris.');
        }

        $lokasi->delete();

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}