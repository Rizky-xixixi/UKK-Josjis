@extends('layouts.app')

@section('title', 'Detail Transaksi Stok')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-invoice me-2 text-info"></i>
                        Detail Transaksi Stok
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('transaksi-stok.edit', $transaksi->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('transaksi-stok.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Informasi Utama -->
                        <div class="col-md-6">
                            <div class="card border mb-4">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-1"></i> Informasi Transaksi</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="150">ID Transaksi</th>
                                            <td><strong>#{{ $transaksi->id }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal</th>
                                            <td>
                                                {{ $transaksi->created_at->format('d/m/Y') }}
                                                <small class="text-muted">({{ $transaksi->created_at->format('H:i') }})</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Jenis</th>
                                            <td>
                                                @if($transaksi->jenis == 'masuk')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-arrow-down me-1"></i> STOK MASUK
                                                    </span>
                                                @elseif($transaksi->jenis == 'keluar')
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-arrow-up me-1"></i> STOK KELUAR
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-adjust me-1"></i> PENYESUAIAN
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Jumlah</th>
                                            <td>
                                                <h5 class="{{ $transaksi->jenis == 'masuk' ? 'text-success' : 'text-danger' }}">
                                                    {{ $transaksi->jenis == 'masuk' ? '+' : '-' }}{{ number_format($transaksi->jumlah) }}
                                                </h5>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Petugas</th>
                                            <td>{{ $transaksi->user->name ?? 'System' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Inventaris -->
                        <div class="col-md-6">
                            <div class="card border mb-4">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-box me-1"></i> Informasi Inventaris</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar-lg me-3">
                                            <div class="avatar-title bg-light text-primary rounded-circle p-3">
                                                <i class="fas fa-box fa-2x"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="mb-1">{{ $transaksi->inventaris->nama }}</h5>
                                            <p class="text-muted mb-0">
                                                {{ $transaksi->inventaris->kode_inventaris }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="mb-1">Stok Saat Ini</h6>
                                                <h3 class="mb-0">{{ number_format($transaksi->inventaris->stok) }}</h3>
                                            </div>
                                            <div class="text-end">
                                                <h6 class="mb-1">Pengaruh Transaksi</h6>
                                                <h4 class="mb-0 {{ $transaksi->jenis == 'masuk' ? 'text-success' : 'text-danger' }}">
                                                    {{ $transaksi->jenis == 'masuk' ? '+' : '-' }}{{ number_format($transaksi->jumlah) }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="col-12">
                            <div class="card border mb-4">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-file-alt me-1"></i> Keterangan Transaksi</h6>
                                </div>
                                <div class="card-body">
                                    <div class="bg-light p-3 rounded">
                                        <p class="mb-0">{{ $transaksi->keterangan }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="{{ route('transaksi-stok.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-list me-1"></i> Semua Transaksi
                                    </a>
                                </div>
                                <div class="btn-group">
                                    <button type="button" 
                                            class="btn btn-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-muted">
                    <small>
                        <i class="fas fa-history me-1"></i>
                        Transaksi direkam pada {{ $transaksi->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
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
                    <strong>{{ $transaksi->inventaris->nama }}</strong><br>
                    <small>
                        {{ $transaksi->jenis == 'masuk' ? 'Stok Masuk' : 'Stok Keluar' }} - 
                        {{ number_format($transaksi->jumlah) }} unit
                    </small>
                </div>
                <p class="text-danger mb-0">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    Stok akan dikembalikan sesuai transaksi ini.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form action="{{ route('transaksi-stok.destroy', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Hapus Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-lg {
        width: 60px;
        height: 60px;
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
    table.table-borderless tr {
        border-bottom: 1px solid #dee2e6;
    }
    table.table-borderless tr:last-child {
        border-bottom: none;
    }
</style>
@endpush