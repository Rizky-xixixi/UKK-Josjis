@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list me-2 text-primary"></i>
                        Manajemen Peminjaman
                    </h5>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-1"></i> Peminjaman Baru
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
                                            <i class="fas fa-clipboard-check"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Total Peminjaman</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['total']) }}</h4>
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
                                            <i class="fas fa-hand-paper"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Sedang Dipinjam</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['dipinjam']) }}</h4>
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
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Telah Dikembalikan</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['dikembalikan']) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-danger">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-muted">Terlambat</h6>
                                            <h4 class="mb-0">{{ number_format($statistik['terlambat']) }}</h4>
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
                                    <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Pencarian</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                <input type="text" name="search" class="form-control" 
                                                       placeholder="Kode/nama peminjam/inventaris..." 
                                                       value="{{ request('search') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                @foreach($statuses as $key => $status)
                                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Peminjam</label>
                                            <select name="peminjam_id" class="form-control select2">
                                                <option value="">Semua Peminjam</option>
                                                @foreach($peminjamList as $peminjam)
                                                    <option value="{{ $peminjam->id }}" {{ request('peminjam_id') == $peminjam->id ? 'selected' : '' }}>
                                                        {{ $peminjam->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Inventaris</label>
                                            <select name="inventaris_id" class="form-control select2">
                                                <option value="">Semua Inventaris</option>
                                                @foreach($inventarisList as $inventaris)
                                                    <option value="{{ $inventaris->id }}" {{ request('inventaris_id') == $inventaris->id ? 'selected' : '' }}>
                                                        {{ $inventaris->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Terlambat</label>
                                            <select name="terlambat" class="form-control">
                                                <option value="">Semua</option>
                                                <option value="1" {{ request('terlambat') == '1' ? 'selected' : '' }}>Ya</option>
                                            </select>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <div class="d-grid gap-2 w-100">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i>
                                                </button>
                                                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">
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
                                    <th>Kode Peminjaman</th>
                                    <th>Peminjam</th>
                                    <th>Inventaris</th>
                                    <th>Tanggal Pinjam</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Status</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $item->kode_peminjaman }}</div>
                                        @if($item->terlambat)
                                            <span class="badge bg-danger">
                                                <i class="fas fa-clock me-1"></i> Terlambat
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-primary rounded-circle">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $item->peminjam->nama }}</h6>
                                                <small class="text-muted">{{ $item->peminjam->kode_peminjam }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-light text-info rounded-circle">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $item->inventaris->nama }}</h6>
                                                <small class="text-muted">{{ $item->inventaris->kode_inventaris }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($item->tanggal_dipinjam)->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $item->waktu_dipinjam }}</small>
                                        @if($item->estimasi_pengembalian)
                                            <div class="mt-1">
                                                <small class="text-muted">Estimasi: {{ \Carbon\Carbon::parse($item->estimasi_pengembalian)->format('d/m/Y') }}</small>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $item->jumlah }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status == 'dipinjam')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-hand-paper me-1"></i> Dipinjam
                                            </span>
                                        @elseif($item->status == 'dikembalikan')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Dikembalikan
                                            </span>
                                        @elseif($item->status == 'rusak')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Rusak
                                            </span>
                                        @else
                                            <span class="badge bg-dark">
                                                <i class="fas fa-question-circle me-1"></i> Hilang
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('peminjaman.show', $item->id) }}" 
                                               class="btn btn-sm btn-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($item->status == 'dipinjam')
                                                <a href="{{ route('peminjaman.edit', $item->id) }}" 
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
                                            @endif
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-danger">
                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                            Hapus Peminjaman
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus peminjaman ini?</p>
                                                        <div class="alert alert-danger">
                                                            <div class="d-flex justify-content-between">
                                                                <div>
                                                                    <strong>{{ $item->kode_peminjaman }}</strong><br>
                                                                    <small>{{ $item->peminjam->nama }}</small>
                                                                </div>
                                                                <span class="badge bg-warning">Dipinjam</span>
                                                            </div>
                                                            <div class="mt-2">
                                                                <small>Inventaris: <strong>{{ $item->inventaris->nama }}</strong></small><br>
                                                                <small>Jumlah: <strong>{{ $item->jumlah }}</strong></small>
                                                            </div>
                                                        </div>
                                                        <p class="text-danger mb-0">
                                                            <i class="fas fa-exclamation-circle me-1"></i>
                                                            Stok inventaris akan dikembalikan.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                        <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST">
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
                                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Belum ada data peminjaman</h5>
                                            <p class="text-muted">Mulai dengan membuat peminjaman baru</p>
                                            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mt-2">
                                                <i class="fas fa-plus-circle me-1"></i> Buat Peminjaman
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
                                Menampilkan <strong>{{ $peminjaman->firstItem() ?? 0 }}</strong> - 
                                <strong>{{ $peminjaman->lastItem() ?? 0 }}</strong> dari 
                                <strong>{{ $peminjaman->total() }}</strong> peminjaman
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $peminjaman->withQueryString()->links() }}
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
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Pilih...",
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