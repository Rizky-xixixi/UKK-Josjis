@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Sub Kategori</h1>
            <p class="text-muted">Kelola sub kategori inventaris perusahaan</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('sub-kategori.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Sub Kategori
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari Sub Kategori</label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari nama sub kategori...">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label for="kategori_id" class="form-label">Filter Kategori</label>
                    <select class="form-select" 
                            id="kategori_id" 
                            name="kategori_id" 
                            data-placeholder="Semua Kategori">
                        <option value=""></option>
                        @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" 
                            {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="sort" class="form-label">Urutkan</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        <option value="inventaris_asc" {{ request('sort') == 'inventaris_asc' ? 'selected' : '' }}>Inventaris ↑</option>
                        <option value="inventaris_desc" {{ request('sort') == 'inventaris_desc' ? 'selected' : '' }}>Inventaris ↓</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('sub-kategori.index') }}" class="btn btn-outline-secondary" title="Reset semua filter">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
            
            @if(request()->hasAny(['search', 'kategori_id', 'sort']))
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> Filter aktif:
                    @if(request('search'))
                    <span class="badge bg-info">Pencarian: "{{ request('search') }}"</span>
                    @endif
                    @if(request('kategori_id'))
                    @php
                        $selectedKategori = $kategoris->firstWhere('id', request('kategori_id'));
                    @endphp
                    @if($selectedKategori)
                    <span class="badge bg-info">Kategori: {{ $selectedKategori->nama }}</span>
                    @endif
                    @endif
                    @if(request('sort'))
                    <span class="badge bg-info">Urutan: {{ 
                        request('sort') == 'terbaru' ? 'Terbaru' : 
                        (request('sort') == 'terlama' ? 'Terlama' : 
                        (request('sort') == 'nama_asc' ? 'Nama A-Z' : 
                        (request('sort') == 'nama_desc' ? 'Nama Z-A' :
                        (request('sort') == 'inventaris_asc' ? 'Inventaris (Sedikit ke Banyak)' : 'Inventaris (Banyak ke Sedikit)')))) 
                    }}</span>
                    @endif
                    <a href="{{ route('sub-kategori.index') }}" class="text-danger ms-2">
                        <small><i class="fas fa-times"></i> Hapus semua filter</small>
                    </a>
                </small>
            </div>
            @endif
        </div>
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="text-muted">
                    @if(method_exists($subKategoris, 'total'))
                        Menampilkan {{ $subKategoris->count() }} dari {{ $subKategoris->total() }} sub kategori
                    @else
                        Menampilkan {{ $subKategoris->count() }} sub kategori
                    @endif
                </span>
            </div>
            @if($subKategoris->count() > 0)
            <div>
                <a href="{{ route('sub-kategori.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($subKategoris->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Sub Kategori</th>
                            <th>Kategori</th>
                            <th>Jumlah Inventaris</th>
                            <th>Keterangan</th>
                            <th width="120" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subKategoris as $subKategori)
                        <tr>
                            <td>{{ ($subKategoris->currentPage() - 1) * $subKategoris->perPage() + $loop->iteration }}</td>
                            <td>
                                <strong>{{ $subKategori->nama }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $subKategori->kategori->nama }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $subKategori->inventaris_count }}</span>
                            </td>
                            <td>
                                @if($subKategori->keterangan)
                                <small class="text-muted" title="{{ $subKategori->keterangan }}">
                                    {{ Str::limit($subKategori->keterangan, 50) }}
                                </small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('sub-kategori.show', $subKategori) }}" 
                                       class="btn btn-outline-info action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Detail">
                                        <i class="ion ion-md-eye"></i>
                                    </a>
                                    <a href="{{ route('sub-kategori.edit', $subKategori) }}" 
                                       class="btn btn-outline-warning action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Edit">
                                        <i class="ion ion-md-create"></i>
                                    </a>
                                    <form action="{{ route('sub-kategori.destroy', $subKategori) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-danger action-btn" 
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Hapus">
                                            <i class="ion ion-md-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($subKategoris->hasPages())
            <div class="mt-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination-modern justify-content-center">
                        @if($subKategoris->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $subKategoris->previousPageUrl() }}" rel="prev">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        @if($subKategoris->currentPage() > 3)
                            <li class="page-item">
                                <a class="page-link" href="{{ $subKategoris->url(1) }}">1</a>
                            </li>
                            @if($subKategoris->currentPage() > 4)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for($i = max(1, $subKategoris->currentPage() - 2); $i <= min($subKategoris->lastPage(), $subKategoris->currentPage() + 2); $i++)
                            <li class="page-item {{ ($subKategoris->currentPage() == $i) ? 'active' : '' }}">
                                <a class="page-link" href="{{ $subKategoris->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor

                        @if($subKategoris->currentPage() < $subKategoris->lastPage() - 2)
                            @if($subKategoris->currentPage() < $subKategoris->lastPage() - 3)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $subKategoris->url($subKategoris->lastPage()) }}">{{ $subKategoris->lastPage() }}</a>
                            </li>
                        @endif

                        @if($subKategoris->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $subKategoris->nextPageUrl() }}" rel="next">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
            
            @else
            <div class="text-center py-5">
                <div class="text-muted mb-3">
                    <i class="fas fa-layer-group fa-3x mb-3"></i><br>
                    @if(request()->hasAny(['search', 'kategori_id']))
                    <h5>Tidak ditemukan sub kategori</h5>
                    <p>Coba ubah kata kunci pencarian atau filter</p>
                    @else
                    <h5>Belum ada sub kategori</h5>
                    <p>Mulai dengan menambahkan sub kategori pertama Anda</p>
                    @endif
                </div>
                <a href="{{ route('sub-kategori.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Sub Kategori
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
$(document).ready(function() {
    @if(request('search'))
    $('#search').focus();
    @endif
    
    $('#kategori_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Semua Kategori',
        allowClear: true,
        width: '100%'
    });
    
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    $('.action-btn').on('click', function(e) {
        if ($(this).hasClass('btn-outline-danger')) {
            if (!confirm('Hapus sub kategori ini?')) {
                e.preventDefault();
            }
        }
    });
});
</script>
@endsection
@endsection