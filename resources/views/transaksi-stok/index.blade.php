@extends('layouts.app')

@section('title', 'Transaksi Stok Inventaris')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-exchange-alt me-2 text-primary"></i>
                        Transaksi Stok Inventaris
                    </h5>
                    <a href="{{ route('transaksi-stok.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-1"></i> Transaksi Baru
                    </a>
                </div>
                
                <!-- Statistik -->
                <div class="card-body border-bottom bg-light">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-cart-plus"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Stok Masuk</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['total_masuk']) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-danger">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-cart-arrow-down"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Stok Keluar</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['total_keluar']) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-info">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-clipboard-list"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Transaksi</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['total_transaksi']) }}</h4>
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
                                    <h6 class="mb-0"><i class="fas fa-filter me-1"></i> Filter Transaksi</h6>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="{{ route('transaksi-stok.index') }}" class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Pencarian</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                <input type="text" name="search" class="form-control" 
                                                       placeholder="Cari inventaris/keterangan..." 
                                                       value="{{ request('search') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Jenis</label>
                                            <select name="jenis" class="form-control">
                                                <option value="">Semua Jenis</option>
                                                <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Stok Masuk</option>
                                                <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Stok Keluar</option>
                                                <option value="penyesuaian" {{ request('jenis') == 'penyesuaian' ? 'selected' : '' }}>Penyesuaian</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Inventaris</label>
                                            <select name="inventaris_id" class="form-control select2">
                                                <option value="">Semua Inventaris</option>
                                                @foreach($inventarisList as $inventaris)
                                                    <option value="{{ $inventaris->id }}" {{ request('inventaris_id') == $inventaris->id ? 'selected' : '' }}>
                                                        {{ $inventaris->kode_inventaris }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Tanggal Mulai</label>
                                            <input type="date" name="tanggal_mulai" class="form-control" 
                                                   value="{{ request('tanggal_mulai') }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Tanggal Selesai</label>
                                            <input type="date" name="tanggal_selesai" class="form-control" 
                                                   value="{{ request('tanggal_selesai') }}">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <div class="d-grid gap-2 w-100">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i>
                                                </button>
                                                <a href="{{ route('transaksi-stok.index') }}" class="btn btn-outline-secondary">
                                                    <i class="fas fa-redo"></i>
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
                                    <th>Tanggal</th>
                                    <th>Inventaris</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Keterangan</th>
                                    <th>Petugas</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksi as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}</td>
                                    <td>
                                        <div class="text-nowrap">
                                            {{ $item->created_at->format('d/m/Y') }}
                                        </div>
                                        <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-primary rounded-circle">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $item->inventaris->nama }}</h6>
                                                <small class="text-muted">{{ $item->inventaris->kode_inventaris }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if($item->jenis == 'masuk')
                                            <span class="badge bg-success">
                                                <i class="fas fa-arrow-down me-1"></i> MASUK
                                            </span>
                                        @elseif($item->jenis == 'keluar')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-arrow-up me-1"></i> KELUAR
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-adjust me-1"></i> PENYESUAIAN
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="fw-bold {{ $item->jenis == 'masuk' ? 'text-success' : 'text-danger' }}">
                                            {{ $item->jenis == 'masuk' ? '+' : '-' }}{{ number_format($item->jumlah) }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" 
                                             data-bs-toggle="tooltip" 
                                             title="{{ $item->keterangan }}">
                                            {{ Str::limit($item->keterangan, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ $item->user->name ?? 'System' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('transaksi-stok.show', $item->id) }}" 
                                               class="btn btn-sm btn-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('transaksi-stok.edit', $item->id) }}" 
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
                                                            Hapus Transaksi
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>
                                                        <div class="alert alert-danger">
                                                            <div class="d-flex justify-content-between">
                                                                <strong>{{ $item->inventaris->nama }}</strong>
                                                                <span class="badge bg-{{ $item->jenis == 'masuk' ? 'success' : 'danger' }}">
                                                                    {{ $item->jenis }}
                                                                </span>
                                                            </div>
                                                            <div class="mt-2">
                                                                <small>Jumlah: <strong>{{ number_format($item->jumlah) }}</strong></small><br>
                                                                <small>Tanggal: {{ $item->created_at->format('d/m/Y H:i') }}</small>
                                                            </div>
                                                        </div>
                                                        <p class="text-danger mb-0">
                                                            <i class="fas fa-exclamation-circle me-1"></i>
                                                            Stok akan dikembalikan sesuai transaksi.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                        <form action="{{ route('transaksi-stok.destroy', $item->id) }}" method="POST">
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
                                    <td colspan="8" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Belum ada transaksi stok</h5>
                                            <p class="text-muted">Mulai dengan membuat transaksi stok baru</p>
                                            <a href="{{ route('transaksi-stok.create') }}" class="btn btn-primary mt-2">
                                                <i class="fas fa-plus-circle me-1"></i> Buat Transaksi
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
                                Menampilkan <strong>{{ $transaksi->firstItem() ?? 0 }}</strong> - 
                                <strong>{{ $transaksi->lastItem() ?? 0 }}</strong> dari 
                                <strong>{{ $transaksi->total() }}</strong> transaksi
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $transaksi->withQueryString()->links() }}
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
    .text-success { color: #28a745 !important; }
    .text-danger { color: #dc3545 !important; }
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Pilih inventaris...",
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