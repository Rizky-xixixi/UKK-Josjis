<?php

namespace App\Http\Controllers;

use App\Models\SubKategori;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SubKategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = SubKategori::with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }])
            ->withCount('inventaris')
            ->orderBy('nama');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        // Filter kategori
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Pagination
        $subKategoris = $query->paginate(10)->withQueryString();
        
        // AMBIL DATA DENGAN CACHE
        $kategoris = Cache::remember('kategori_dropdown_all', 300, function () {
            return Kategori::select('id', 'nama')
                ->orderBy('nama')
                ->get();
        });

        return view('sub-kategori.index', compact('subKategoris', 'kategoris'));
    }

    public function create()
    {
        // AMBIL DATA DENGAN CACHE
        $kategoris = Cache::remember('kategori_dropdown_create', 300, function () {
            return Kategori::select('id', 'nama')
                ->orderBy('nama')
                ->get();
        });
            
        return view('sub-kategori.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'keterangan' => 'nullable|string|max:500'
        ]);

        SubKategori::create($request->all());

        // CLEAR CACHE setelah membuat data baru
        Cache::forget('subkategori_dropdown_all');
        Cache::forget('subkategori_dropdown_grouped');
        Cache::forget('kategori_dropdown_all');

        return redirect()->route('sub-kategori.index')
            ->with('success', 'Sub Kategori berhasil ditambahkan');
    }

    public function show($id)
    {
        $subKategori = SubKategori::with(['kategori' => function($q) {
                $q->select('id', 'nama');
            }, 'inventaris' => function ($query) {
                $query->orderBy('nama');
            }])->findOrFail($id);

        return view('sub-kategori.show', compact('subKategori'));
    }

    public function edit(SubKategori $subKategori)
    {
        $kategoris = Cache::remember('kategori_dropdown_edit', 300, function () {
            return Kategori::select('id', 'nama')
                ->orderBy('nama')
                ->get();
        });
            
        return view('sub-kategori.edit', compact('subKategori', 'kategoris'));
    }

    public function update(Request $request, SubKategori $subKategori)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'keterangan' => 'nullable|string|max:500'
        ]);

        $subKategori->update($request->all());

        // CLEAR CACHE setelah update
        Cache::forget('subkategori_dropdown_all');
        Cache::forget('subkategori_dropdown_grouped');

        return redirect()->route('sub-kategori.index')
            ->with('success', 'Sub Kategori berhasil diperbarui');
    }

    public function destroy(SubKategori $subKategori)
    {
        if ($subKategori->inventaris()->count() > 0) {
            return redirect()->route('sub-kategori.index')
                ->with('error', 'Tidak dapat menghapus sub kategori yang memiliki inventaris');
        }

        $subKategori->delete();

        // CLEAR CACHE setelah delete
        Cache::forget('subkategori_dropdown_all');
        Cache::forget('subkategori_dropdown_grouped');
        
        return redirect()->route('sub-kategori.index')
            ->with('success', 'Sub Kategori berhasil dihapus');
    }
}