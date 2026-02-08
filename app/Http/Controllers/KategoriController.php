<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount(['subKategoris', 'inventaris'])
            ->orderBy('nama');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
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
                case 'subkategori_asc':
                    $query->orderBy('sub_kategoris_count', 'asc');
                    break;
                case 'subkategori_desc':
                    $query->orderBy('sub_kategoris_count', 'desc');
                    break;
                case 'inventaris_asc':
                    $query->orderBy('inventaris_count', 'asc');
                    break;
                case 'inventaris_desc':
                    $query->orderBy('inventaris_count', 'desc');
                    break;
                default: // terbaru
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            // Default sorting jika tidak ada sort parameter
            $query->orderBy('nama', 'asc');
        }

        // Pagination
        $kategoris = $query->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',
            'keterangan' => 'nullable|string|max:500'
        ]);

        Kategori::create($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(Kategori $kategori)
    {
        $kategori->load(['subKategoris' => function ($query) {
            $query->withCount('inventaris')->orderBy('nama');
        }]);

        return view('kategori.show', compact('kategori'));
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama,' . $kategori->id,
            'keterangan' => 'nullable|string|max:500'
        ]);

        $kategori->update($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->subKategoris()->count() > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki sub kategori');
        }

        $kategori->delete();
        
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}