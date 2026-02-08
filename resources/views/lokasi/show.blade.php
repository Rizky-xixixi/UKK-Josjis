@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lokasi.index') }}">Lokasi</a></li>
                    <li class="breadcrumb-item active">{{ $lokasi->nama_lokasi }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center">
                <h1 class="h3 mb-0 text-gray-800">{{ $lokasi->nama_lokasi }}</h1>
                <div class="ms-3">
                    <span class="badge bg-primary fs-6">{{ $lokasi->kode_ruangan }}</span>
                </div>
                <div class="ms-2">
                    <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Detail Lokasi</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Nama Lokasi</small>
                            <p class="mb-0 fs-5"><strong>{{ $lokasi->nama_lokasi }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Kode Ruangan</small>
                            <p class="mb-0 fs-5"><code>{{ $lokasi->kode_ruangan }}</code></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Jumlah Inventaris</small>
                            <p class="mb-0">
                                <span class="badge bg-info fs-6">{{ $lokasi->jumlah_inventaris }}</span>
                                <span class="ms-2 text-muted">item</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Dibuat</small>
                            <p class="mb-0">{{ $lokasi->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    @if($lokasi->keterangan)
                    <div class="mb-3">
                        <small class="text-muted d-block">Keterangan</small>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($lokasi->keterangan)) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Daftar Inventaris di Lokasi Ini -->
            @if($lokasi->inventaris->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        Inventaris di Lokasi Ini 
                        <span class="badge bg-secondary">{{ $lokasi->inventaris->count() }}</span>
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Pembelian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lokasi->inventaris as $inventari)
                                <tr>
                                    <td>
                                        <code class="text-primary">{{ $inventari->kode_inventaris }}</code>
                                    </td>
                                    <td>{{ $inventari->nama }}</td>
                                    <td>
                                        <small>{{ $inventari->subKategori->nama }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $inventari->tanggal_pembelian->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('inventaris.show', $inventari) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-box-open fa-3x text-muted"></i>
                    </div>
                    <h5 class="text-muted">Belum ada inventaris di lokasi ini</h5>
                    <p class="text-muted mb-4">Tambahkan inventaris dan pilih lokasi ini</p>
                    <a href="{{ route('inventaris.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Inventaris
                    </a>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Card Informasi Singkat -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Statistik</h6>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Total Inventaris</span>
                            <span class="badge bg-info fs-6">{{ $lokasi->jumlah_inventaris }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-info" 
                                 style="width: {{ min(100, $lokasi->jumlah_inventaris * 10) }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Tanggal Dibuat</small>
                        <div class="d-flex align-items-center mt-1">
                            <i class="fas fa-calendar-plus text-success me-2"></i>
                            <div>
                                <div>{{ $lokasi->created_at->format('d F Y') }}</div>
                                <small class="text-muted">{{ $lokasi->created_at->format('H:i:s') }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Terakhir Diperbarui</small>
                        <div class="d-flex align-items-center mt-1">
                            <i class="fas fa-calendar-check text-warning me-2"></i>
                            <div>
                                <div>{{ $lokasi->updated_at->format('d F Y') }}</div>
                                <small class="text-muted">{{ $lokasi->updated_at->format('H:i:s') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Action -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Aksi</h6>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Lokasi
                        </a>
                        
                        <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" 
                              onsubmit="return confirm('Hapus lokasi {{ $lokasi->nama_lokasi }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" 
                                    {{ $lokasi->jumlah_inventaris > 0 ? 'disabled' : '' }}
                                    title="{{ $lokasi->jumlah_inventaris > 0 ? 'Tidak dapat menghapus lokasi yang masih memiliki inventaris' : '' }}">
                                <i class="fas fa-trash"></i> Hapus Lokasi
                            </button>
                        </form>
                        
                        <a href="{{ route('inventaris.create') }}" class="btn btn-outline-primary">
                            <i class="fas fa-plus"></i> Tambah Inventaris
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection