@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kategori.show', $subKategori->kategori) }}">{{ $subKategori->kategori->nama }}</a></li>
                    <li class="breadcrumb-item active">{{ $subKategori->nama }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center">
                <h1 class="h3 mb-0 text-gray-800">{{ $subKategori->nama }}</h1>
                <div class="ms-3">
                    <span class="badge bg-secondary">{{ $subKategori->kategori->nama }}</span>
                </div>
                <div class="ms-2">
                    <a href="{{ route('sub-kategori.edit', $subKategori) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
            @if($subKategori->keterangan)
            <p class="text-muted">{{ $subKategori->keterangan }}</p>
            @endif
        </div>
        <div class="col-auto">
            <a href="{{ route('inventaris.create') }}?sub_kategori={{ $subKategori->id }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Inventaris
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Informasi Sub Kategori</h6>
                    <div class="mb-3">
                        <small class="text-muted d-block">Kategori Induk</small>
                        <div class="d-flex align-items-center mt-1">
                            <i class="fas fa-folder text-primary me-2"></i>
                            <span>{{ $subKategori->kategori->nama }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Total Inventaris</small>
                        <h4 class="mb-0">{{ $subKategori->inventaris->count() }}</h4>
                    </div>
                    <div>
                        <small class="text-muted d-block">Dibuat</small>
                        <span class="text-muted">{{ $subKategori->created_at->format('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-3 pb-0">
                    <div>
                        <h5 class="mb-0">Daftar Inventaris</h5>
                        <p class="text-muted">Item inventaris dalam sub kategori ini</p>
                    </div>
                    <div>
                        <a href="{{ route('inventaris.create') }}?sub_kategori={{ $subKategori->id }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($subKategori->inventaris->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Inventaris</th>
                                    <th>Tanggal Pembelian</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subKategori->inventaris as $item)
                                <tr>
                                    <td>
                                        <code class="text-primary">{{ $item->kode_inventaris }}</code>
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->tanggal_pembelian_formatted }}</td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('inventaris.show', $item) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('inventaris.edit', $item) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-box-open fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted">Belum ada inventaris</h5>
                        <p class="text-muted">Tambahkan inventaris untuk mulai mengelola aset</p>
                        <a href="{{ route('inventaris.create') }}?sub_kategori={{ $subKategori->id }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Inventaris Pertama
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection