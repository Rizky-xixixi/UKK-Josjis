<!-- resources/views/peminjaman/show.blade.php -->
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-invoice me-2 text-info"></i>
                        Detail Peminjaman
                    </h5>
                    <div class="btn-group">
                        @if($peminjaman->status == 'dipinjam')
                            <a href="{{ route('peminjaman.edit', $peminjaman->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                        @endif
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Header Info -->
                        <div class="col-12 mb-4">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h3 class="mb-1">{{ $peminjaman->kode_peminjaman }}</h3>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($peminjaman->status == 'dipinjam')
                                                    <span class="badge bg-warning fs-6">
                                                        <i class="fas fa-hand-paper me-1"></i> DIPINJAM
                                                    </span>
                                                @elseif($peminjaman->status == 'dikembalikan')
                                                    <span class="badge bg-success fs-6">
                                                        <i class="fas fa-check-circle me-1"></i> DIKEMBALIKAN
                                                    </span>
                                                @elseif($peminjaman->status == 'rusak')
                                                    <span class="badge bg-danger fs-6">
                                                        <i class="fas fa-times-circle me-1"></i> RUSAK
                                                    </span>
                                                @else
                                                    <span class="badge bg-dark fs-6">
                                                        <i class="fas fa-question-circle me-1"></i> HILANG
                                                    </span>
                                                @endif
                                                
                                                @if($peminjaman->terlambat)
                                                    <span class="badge bg-danger fs-6">
                                                        <i class="fas fa-clock me-1"></i> TERLAMBAT
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <small class="text-muted">
                                                Dibuat: {{ $peminjaman->created_at->format('d/m/Y H:i') }}<br>
                                                Oleh: {{ $peminjaman->user->name ?? 'System' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Peminjam -->
                        <div class="col-md-6">
                            <div class="card border mb-4">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-user me-1"></i> Informasi Peminjam</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar-lg me-3">
                                            <div class="avatar-title bg-primary text-white rounded-circle p-3">
                                                <i class="fas fa-user fa-2x"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="mb-1">{{ $peminjaman->peminjam->nama }}</h5>
                                            <p class="text-muted mb-0">
                                                {{ $peminjaman->peminjam->kode_peminjam }} • 
                                                {{ ucfirst($peminjaman->peminjam->tipe) }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="120">Username</th>
                                            <td>{{ $peminjaman->peminjam->username }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $peminjaman->peminjam->email ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Telepon</th>
                                            <td>{{ $peminjaman->peminjam->no_telepon ?? '-' }}</td>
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
                                            <div class="avatar-title bg-info text-white rounded-circle p-3">
                                                <i class="fas fa-box fa-2x"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h5 class="mb-1">{{ $peminjaman->inventaris->nama }}</h5>
                                            <p class="text-muted mb-0">
                                                {{ $peminjaman->inventaris->kode_inventaris }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Jumlah Dipinjam</h6>
                                                <h3 class="mb-0">{{ $peminjaman->jumlah }}</h3>
                                            </div>
                                            <div class="text-end">
                                                <h6 class="mb-1">Stok Saat Ini</h6>
                                                <h3 class="mb-0">{{ $peminjaman->inventaris->stok }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Peminjaman -->
                        <div class="col-12">
                            <div class="card border mb-4">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0"><i class="fas fa-history me-1"></i> Timeline Peminjaman</h6>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Peminjaman</h6>
                                                <p class="text-muted mb-0">
                                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_dipinjam)->format('d/m/Y') }} 
                                                    {{ $peminjaman->waktu_dipinjam }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        @if($peminjaman->status != 'dipinjam')
                                            <div class="timeline-item">
                                                <div class="timeline-marker {{ $peminjaman->status == 'dikembalikan' ? 'bg-success' : 'bg-danger' }}"></div>
                                                <div class="timeline-content">
                                                    <h6 class="mb-1">Pengembalian - {{ ucfirst($peminjaman->status) }}</h6>
                                                    <p class="text-muted mb-0">
                                                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_dikembalikan)->format('d/m/Y') }} 
                                                        {{ $peminjaman->waktu_dikembalikan }}
                                                    </p>
                                                    @if($peminjaman->catatan_pengembalian)
                                                        <div class="alert alert-light mt-2">
                                                            <strong>Catatan:</strong> {{ $peminjaman->catatan_pengembalian }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        
                                        <!-- Keterlambatan Info -->
                                        @if($terlambatInfo && $peminjaman->status == 'dipinjam')
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-warning"></div>
                                                <div class="timeline-content">
                                                    <h6 class="mb-1">Batas Pengembalian</h6>
                                                    <p class="text-muted mb-0">
                                                        {{ $terlambatInfo['batas_waktu'] }}
                                                    </p>
                                                    @if($terlambatInfo['terlambat'])
                                                        <div class="alert alert-danger mt-2">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            <strong>Terlambat!</strong> Sudah melewati batas waktu.
                                                        </div>
                                                    @else
                                                        <div class="alert alert-success mt-2">
                                                            <i class="fas fa-clock me-1"></i>
                                                            <strong>Sisa waktu:</strong> {{ $terlambatInfo['sisa_waktu'] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan -->
                        @if($peminjaman->catatan)
                            <div class="col-12">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-sticky-note me-1"></i> Catatan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $peminjaman->catatan }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    @if($peminjaman->status == 'dipinjam')
                                        <button type="button" 
                                                class="btn btn-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#pengembalianModal">
                                            <i class="fas fa-check-circle me-1"></i> Proses Pengembalian
                                        </button>
                                        
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal">
                                            <i class="fas fa-trash me-1"></i> Hapus Peminjaman
                                        </button>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-list me-1"></i> Semua Peminjaman
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pengembalian Modal -->
@if($peminjaman->status == 'dipinjam')
<div class="modal fade" id="pengembalianModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success">
                    <i class="fas fa-check-circle me-2"></i>
                    Proses Pengembalian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('peminjaman.update-status', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">Informasi Peminjaman</h6>
                                <p class="mb-0">
                                    <strong>{{ $peminjaman->kode_peminjaman }}</strong> • 
                                    {{ $peminjaman->peminjam->nama }} • 
                                    {{ $peminjaman->inventaris->nama }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Status Pengembalian <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="dikembalikan">Dikembalikan (Normal)</option>
                                <option value="rusak">Rusak</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_dikembalikan" 
                                   class="form-control" 
                                   value="{{ date('Y-m-d') }}" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu Dikembalikan (WIB) <span class="text-danger">*</span></label>
                            <input type="time" name="waktu_dikembalikan" 
                                   class="form-control" 
                                   value="{{ date('H:i') }}" 
                                   required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan Pengembalian <span class="text-danger">*</span></label>
                            <textarea name="catatan_pengembalian" class="form-control" rows="3" required
                                      placeholder="Deskripsi kondisi inventaris saat dikembalikan..."></textarea>
                        </div>
                    </div>

                    <!-- Keterlambatan Warning -->
                    @php
                        $tanggalPinjam = \Carbon\Carbon::parse($peminjaman->tanggal_dipinjam . ' ' . $peminjaman->waktu_dipinjam);
                        $batasWaktu = $tanggalPinjam->copy()->addHours(24);
                        $sekarang = \Carbon\Carbon::now('Asia/Jakarta');
                    @endphp
                    @if($sekarang->greaterThan($batasWaktu))
                        <div class="alert alert-danger mt-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                <div>
                                    <h6 class="mb-1">Peminjaman Terlambat!</h6>
                                    <p class="mb-0">
                                        Batas pengembalian: <strong>{{ $batasWaktu->format('d/m/Y H:i') }}</strong><br>
                                        Terlambat: <strong>{{ $sekarang->diffForHumans($batasWaktu, true) }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Proses Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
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
                            <strong>{{ $peminjaman->kode_peminjaman }}</strong><br>
                            <small>{{ $peminjaman->peminjam->nama }}</small>
                        </div>
                        <span class="badge bg-warning">Dipinjam</span>
                    </div>
                    <div class="mt-2">
                        <small>Inventaris: <strong>{{ $peminjaman->inventaris->nama }}</strong></small><br>
                        <small>Jumlah: <strong>{{ $peminjaman->jumlah }}</strong></small>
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
                <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}" method="POST">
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
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 5px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        z-index: 1;
    }
    .timeline-content {
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
        border-left: 3px solid #dee2e6;
    }
</style>
@endpush