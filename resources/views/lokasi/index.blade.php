@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Daftar Lokasi</h1>
            <p class="text-muted">Kelola data lokasi inventaris</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('lokasi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Lokasi
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lokasi.index') }}">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Cari lokasi, kode ruangan, atau keterangan...">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @if(request('search'))
                            <a href="{{ route('lokasi.index') }}" class="btn btn-outline-danger">
                                <i class="fas fa-times"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                            <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                            <option value="kode_asc" {{ request('sort') == 'kode_asc' ? 'selected' : '' }}>Kode A-Z</option>
                            <option value="kode_desc" {{ request('sort') == 'kode_desc' ? 'selected' : '' }}>Kode Z-A</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($lokasis->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode Ruangan</th>
                            <th>Nama Lokasi</th>
                            <th>Jumlah Inventaris</th>
                            <th>Keterangan</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lokasis as $lokasi)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $lokasi->kode_ruangan }}</span>
                            </td>
                            <td>
                                <strong>{{ $lokasi->nama_lokasi }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $lokasi->inventaris_count }}</span>
                            </td>
                            <td>
                                @if($lokasi->keterangan)
                                <small class="text-muted">{{ Str::limit($lokasi->keterangan, 50) }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $lokasi->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('lokasi.show', $lokasi) }}" 
                                       class="btn btn-outline-info action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Detail">
                                        <i class="ion ion-md-eye"></i>
                                    </a>
                                    <a href="{{ route('lokasi.edit', $lokasi) }}" 
                                       class="btn btn-outline-warning action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Edit">
                                        <i class="ion ion-md-create"></i>
                                    </a>
                                    <form action="{{ route('lokasi.destroy', $lokasi) }}" 
                                          method="POST" class="d-inline">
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

            <div class="d-flex justify-content-center mt-4">
                {{ $lokasis->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-building fa-3x text-muted"></i>
                </div>
                <h5 class="text-muted">Belum ada data lokasi</h5>
                <p class="text-muted mb-4">Tambahkan lokasi baru untuk mengelola inventaris</p>
                <a href="{{ route('lokasi.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Lokasi Pertama
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
$(document).ready(function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    $('.action-btn').on('click', function(e) {
        if ($(this).hasClass('btn-outline-danger')) {
            if (!confirm('Hapus lokasi ini?')) {
                e.preventDefault();
            }
        }
    });
});
</script>
@endsection
@endsection