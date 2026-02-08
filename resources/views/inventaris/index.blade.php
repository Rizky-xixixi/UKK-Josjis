@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Daftar Inventaris</h1>
            <p class="text-muted">Kelola semua barang inventaris</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('inventaris.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Inventaris
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('inventaris.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama, kode, atau keterangan...">
                            @if(request('search'))
                            <a href="{{ route('inventaris.index', request()->except('search')) }}" 
                               class="btn btn-outline-danger" title="Hapus pencarian">
                                <i class="fas fa-times"></i>
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="sub_kategori_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Sub Kategori</option>
                            @foreach($subKategoris as $subKategori)
                            <option value="{{ $subKategori->id }}" 
                                    {{ request('sub_kategori_id') == $subKategori->id ? 'selected' : '' }}>
                                {{ $subKategori->nama }} 
                                @if($subKategori->kategori)
                                    ({{ $subKategori->kategori->nama }})
                                @else
                                    (Tanpa Kategori)
                                @endif
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="lokasi_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Lokasi</option>
                            @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}" 
                                    {{ request('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                @if($lokasi->kode_ruangan)
                                    {{ $lokasi->kode_ruangan }} - 
                                @endif
                                {{ $lokasi->nama_lokasi }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                            <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                            <option value="pembelian_desc" {{ request('sort') == 'pembelian_desc' ? 'selected' : '' }}>Pembelian Terbaru</option>
                            <option value="pembelian_asc" {{ request('sort') == 'pembelian_asc' ? 'selected' : '' }}>Pembelian Terlama</option>
                            <option value="lokasi_asc" {{ request('sort') == 'lokasi_asc' ? 'selected' : '' }}>Lokasi A-Z</option>
                            <option value="lokasi_desc" {{ request('sort') == 'lokasi_desc' ? 'selected' : '' }}>Lokasi Z-A</option>
                        </select>
                    </div>
                </div>

                @if(request()->has('search') || request()->has('sub_kategori_id') || request()->has('lokasi_id'))
                <div class="row mt-3">
                    <div class="col">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="text-muted small">Filter aktif:</span>
                            
                            @if(request('search'))
                            <span class="badge bg-primary">
                                Pencarian: "{{ request('search') }}"
                                <a href="{{ route('inventaris.index', request()->except('search')) }}" 
                                   class="text-white ms-1" style="text-decoration: none;">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            @endif
                            
                            @if(request('sub_kategori_id'))
                            @php
                                $selectedSubKategori = $subKategoris->firstWhere('id', request('sub_kategori_id'));
                            @endphp
                            @if($selectedSubKategori)
                            <span class="badge bg-info">
                                Sub Kategori: {{ $selectedSubKategori->nama }}
                                @if($selectedSubKategori->kategori)
                                    ({{ $selectedSubKategori->kategori->nama }})
                                @endif
                                <a href="{{ route('inventaris.index', request()->except('sub_kategori_id')) }}" 
                                   class="text-white ms-1" style="text-decoration: none;">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            @endif
                            @endif
                            
                            @if(request('lokasi_id'))
                            @php
                                $selectedLokasi = $lokasis->firstWhere('id', request('lokasi_id'));
                            @endphp
                            @if($selectedLokasi)
                            <span class="badge bg-success">
                                Lokasi: {{ $selectedLokasi->nama_lokasi }}
                                <a href="{{ route('inventaris.index', request()->except('lokasi_id')) }}" 
                                   class="text-white ms-1" style="text-decoration: none;">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            @endif
                            @endif
                            
                            <a href="{{ route('inventaris.index') }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-times"></i> Hapus Semua Filter
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Inventaris
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $inventaris->total() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Kategori
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $subKategoris->where('kategori_id', '!=', null)->unique('kategori_id')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Lokasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $lokasis->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Inventaris Baru
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Inventaris::where('created_at', '>=', now()->subDays(30))->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($inventaris->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="60">Gambar</th>
                            <th>Kode & Nama</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Pembelian</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inventaris as $item)
                        <tr>
                            <td>
                                <a href="{{ route('inventaris.show', $item) }}">
                                    @if($item->gambar)
                                    <img src="{{ asset('storage/inventaris/thumbnails/' . $item->gambar) }}" 
                                         alt="{{ $item->nama }}"
                                         class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='{{ asset('images/default-inventory-thumb.png') }}';">
                                    @else
                                    <img src="{{ asset('images/default-inventory-thumb.png') }}" 
                                         alt="{{ $item->nama }}"
                                         class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div>
                                    <a href="{{ route('inventaris.show', $item) }}" 
                                       class="text-decoration-none">
                                        <strong>{{ $item->nama }}</strong>
                                    </a>
                                </div>
                                <div>
                                    <code class="text-primary small">{{ $item->kode_inventaris }}</code>
                                </div>
                                @if($item->keterangan)
                                <div class="small text-muted mt-1">
                                    {{ Str::limit($item->keterangan, 50) }}
                                </div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    @if($item->subKategori && $item->subKategori->kategori)
                                        <span class="badge bg-secondary mb-1">
                                            {{ $item->subKategori->kategori->nama }}
                                        </span>
                                        <span class="badge bg-info">
                                            {{ $item->subKategori->nama }}
                                        </span>
                                    @elseif($item->subKategori)
                                        <span class="badge bg-warning mb-1">
                                            Tanpa Kategori
                                        </span>
                                        <span class="badge bg-info">
                                            {{ $item->subKategori->nama }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Sub Kategori Dihapus
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($item->lokasi)
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    <div>
                                        <div class="fw-medium">{{ $item->lokasi->nama_lokasi }}</div>
                                        @if($item->lokasi->kode_ruangan)
                                        <small class="text-muted">{{ $item->lokasi->kode_ruangan }}</small>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-question-circle"></i> Belum Ditentukan
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-nowrap">
                                    @php
                                        $tanggalPembelian = $item->tanggal_pembelian 
                                            ? (\Carbon\Carbon::parse($item->tanggal_pembelian)->format('d/m/Y'))
                                            : '-';
                                    @endphp
                                    {{ $tanggalPembelian }}
                                </div>
                                <div class="small text-muted">
                                    @if($item->created_at)
                                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $tanggalPembelian = $item->tanggal_pembelian ? \Carbon\Carbon::parse($item->tanggal_pembelian) : null;
                                    $usia = $tanggalPembelian ? now()->diffInMonths($tanggalPembelian) : 0;
                                    
                                    if ($usia <= 6) {
                                        $status = 'baru';
                                        $color = 'success';
                                        $icon = 'fa-bolt';
                                    } elseif ($usia <= 24) {
                                        $status = 'baik';
                                        $color = 'info';
                                        $icon = 'fa-check-circle';
                                    } elseif ($usia <= 60) {
                                        $status = 'perlu perawatan';
                                        $color = 'warning';
                                        $icon = 'fa-tools';
                                    } else {
                                        $status = 'perlu diganti';
                                        $color = 'danger';
                                        $icon = 'fa-exclamation-triangle';
                                    }
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    <i class="fas {{ $icon }} me-1"></i>
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('inventaris.show', $item) }}" 
                                       class="btn btn-sm btn-outline-info action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Detail">
                                        <i class="ion ion-md-eye"></i>
                                    </a>
                                    <a href="{{ route('inventaris.edit', $item) }}" 
                                       class="btn btn-sm btn-outline-warning action-btn" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Edit">
                                        <i class="ion ion-md-create"></i>
                                    </a>
                                    <form action="{{ route('inventaris.destroy', $item) }}" 
                                          method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger action-btn delete-btn" 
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

            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $inventaris->firstItem() }} - {{ $inventaris->lastItem() }} 
                    dari {{ $inventaris->total() }} item
                </div>
                <div>
                    {{ $inventaris->links() }}
                </div>
            </div>
            @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-box-open fa-3x text-muted"></i>
                </div>
                <h5 class="text-muted">Tidak ada data inventaris</h5>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'sub_kategori_id', 'lokasi_id']))
                    Coba hapus filter untuk melihat semua inventaris
                    @else
                    Tambahkan inventaris pertama Anda
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('inventaris.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Inventaris
                    </a>
                    @if(request()->hasAny(['search', 'sub_kategori_id', 'lokasi_id']))
                    <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-redo"></i> Hapus Filter
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
$(document).ready(function() {
    $('select[name="sub_kategori_id"], select[name="lokasi_id"]').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih filter...',
        allowClear: true,
        width: '100%'
    });

    $('select[name="sub_kategori_id"], select[name="lokasi_id"]').on('select2:select select2:unselect', function() {
        $('#filterForm').submit();
    });

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    $('.delete-btn').click(function(e) {
        if (!confirm('Hapus inventaris ini?')) {
            e.preventDefault();
        }
    });
});
</script>
@endsection
@endsection