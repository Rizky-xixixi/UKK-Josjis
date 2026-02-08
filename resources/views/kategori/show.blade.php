@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
                    <li class="breadcrumb-item active">{{ $kategori->nama }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center">
                <h1 class="h3 mb-0 text-gray-800">{{ $kategori->nama }}</h1>
                <div class="ms-3">
                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
            @if($kategori->keterangan)
            <p class="text-muted">{{ $kategori->keterangan }}</p>
            @endif
        </div>
        <div class="col-auto">
            <a href="{{ route('sub-kategori.create') }}?kategori={{ $kategori->id }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Sub Kategori
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Informasi Kategori</h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">Jumlah Sub Kategori</small>
                        <h5 class="mb-0">{{ $kategori->subKategoris->count() }}</h5>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Total Inventaris</small>
                        <h5 class="mb-0">{{ $kategori->inventaris->count() }}</h5>
                    </div>
                    <div>
                        <small class="text-muted d-block">Dibuat</small>
                        <span class="text-muted">{{ $kategori->created_at->format('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h5 class="mb-0">Sub Kategori</h5>
                    <p class="text-muted">Daftar sub kategori dalam kategori ini</p>
                </div>
                <div class="card-body">
                    @if($kategori->subKategoris->count() > 0)
                    <div class="list-group">
                        @foreach($kategori->subKategoris as $subKategori)
                        <div class="list-group-item list-group-item-action border-0 rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $subKategori->nama }}</h6>
                                    @if($subKategori->keterangan)
                                    <p class="mb-1 text-muted small">{{ $subKategori->keterangan }}</p>
                                    @endif
                                    <small class="text-muted">
                                        {{ $subKategori->inventaris_count }} item inventaris
                                    </small>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('sub-kategori.show', $subKategori) }}" class="btn btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('sub-kategori.edit', $subKategori) }}" class="btn btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-folder-open fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted">Belum ada sub kategori</h5>
                        <p class="text-muted">Tambahkan sub kategori untuk mulai mengelola inventaris</p>
                        <a href="{{ route('sub-kategori.create') }}?kategori={{ $kategori->id }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Sub Kategori Pertama
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection