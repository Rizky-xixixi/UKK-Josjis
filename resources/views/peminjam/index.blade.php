@extends('layouts.app')

@section('title', 'Manajemen Peminjam')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2 text-primary"></i>
                        Data Peminjam
                    </h5>
                    <a href="{{ route('peminjam.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-1"></i> Tambah Peminjam
                    </a>
                </div>
                
                <!-- Statistik -->
                <div class="card-body border-bottom bg-light">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Peminjam</h6>
                                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Karyawan</h6>
                                            <h4 class="mb-0">{{ $stats['karyawan'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-school"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Kelas</h6>
                                            <h4 class="mb-0">{{ $stats['kelas'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-user-friends"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Lainnya</h6>
                                            <h4 class="mb-0">{{ $stats['lainnya'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-filter me-1"></i> Filter & Pencarian</h6>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="{{ route('peminjam.index') }}" class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Pencarian</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                <input type="text" name="search" class="form-control" 
                                                       placeholder="Cari nama, kode, atau username..." 
                                                       value="{{ request('search') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Tipe Peminjam</label>
                                            <select name="tipe" class="form-control select2">
                                                <option value="">Semua Tipe</option>
                                                <option value="karyawan" {{ request('tipe') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                                                <option value="kelas" {{ request('tipe') == 'kelas' ? 'selected' : '' }}>Kelas</option>
                                                <option value="lainnya" {{ request('tipe') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Urutkan Berdasarkan</label>
                                            <select name="sort" class="form-control">
                                                <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Terbaru</option>
                                                <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                                                <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                                                <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                                                <option value="kode_asc" {{ request('sort') == 'kode_asc' ? 'selected' : '' }}>Kode A-Z</option>
                                                <option value="kode_desc" {{ request('sort') == 'kode_desc' ? 'selected' : '' }}>Kode Z-A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <div class="d-grid gap-2 w-100">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-filter me-1"></i> Terapkan
                                                </button>
                                                <a href="{{ route('peminjam.index') }}" class="btn btn-outline-secondary">
                                                    <i class="fas fa-redo me-1"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Tipe</th>
                                    <th>Kontak</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjam as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($peminjam->currentPage() - 1) * $peminjam->perPage() }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item->kode_peminjam }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-primary rounded-circle">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $item->nama }}</h6>
                                                <small class="text-muted">ID: {{ $item->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->username }}</td>
                                    <td>
                                        @if($item->tipe == 'karyawan')
                                            <span class="badge bg-success"><i class="fas fa-user-tie me-1"></i> Karyawan</span>
                                        @elseif($item->tipe == 'kelas')
                                            <span class="badge bg-info"><i class="fas fa-school me-1"></i> Kelas</span>
                                        @else
                                            <span class="badge bg-warning"><i class="fas fa-user-friends me-1"></i> Lainnya</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->email)
                                            <div class="mb-1">
                                                <i class="fas fa-envelope text-primary me-1"></i>
                                                <small>{{ $item->email }}</small>
                                            </div>
                                        @endif
                                        @if($item->no_telepon)
                                            <div>
                                                <i class="fas fa-phone text-success me-1"></i>
                                                <small>{{ $item->no_telepon }}</small>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('peminjam.show', $item->id) }}" 
                                               class="btn btn-sm btn-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('peminjam.edit', $item->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               data-bs-toggle="tooltip" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $item->id }}"
                                                    data-bs-toggle="tooltip" 
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-danger">
                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                            Konfirmasi Hapus
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus peminjam:</p>
                                                        <div class="alert alert-danger">
                                                            <strong>{{ $item->nama }}</strong><br>
                                                            <small>{{ $item->kode_peminjam }} • {{ $item->tipe }}</small>
                                                        </div>
                                                        <p class="text-danger mb-0">
                                                            <i class="fas fa-exclamation-circle me-1"></i>
                                                            Data yang dihapus tidak dapat dikembalikan.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                        <form action="{{ route('peminjam.destroy', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash me-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Tidak ada data peminjam</h5>
                                            <p class="text-muted">Mulai dengan menambahkan data peminjam baru</p>
                                            <a href="{{ route('peminjam.create') }}" class="btn btn-primary mt-2">
                                                <i class="fas fa-plus-circle me-1"></i> Tambah Peminjam
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="text-muted">
                                Menampilkan <strong>{{ $peminjam->firstItem() ?? 0 }}</strong> - 
                                <strong>{{ $peminjam->lastItem() ?? 0 }}</strong> dari 
                                <strong>{{ $peminjam->total() }}</strong> data
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $peminjam->withQueryString()->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .avatar-sm {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-title {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-state {
        padding: 3rem 0;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Pilih tipe...",
            allowClear: true,
            width: '100%'
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush