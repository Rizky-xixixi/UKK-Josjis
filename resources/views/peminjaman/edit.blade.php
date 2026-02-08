<!-- resources/views/peminjaman/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Data Peminjaman')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2 text-warning"></i>
                        Edit Data Peminjaman
                    </h5>
                    <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i> Detail
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" id="formEditPeminjaman">
                        @csrf
                        @method('PUT')
                        
                        <!-- Alert jika status bukan dipinjam -->
                        @if($peminjaman->status != 'dipinjam')
                            <div class="alert alert-danger mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Peminjaman Tidak Dapat Diedit</h5>
                                        <p class="mb-0">
                                            Hanya peminjaman dengan status "Dipinjam" yang dapat diedit. 
                                            Status saat ini: <strong>{{ ucfirst($peminjaman->status) }}</strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <!-- Informasi Peminjam -->
                            <div class="col-md-6">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-user me-1"></i> Informasi Peminjam</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Pilih Peminjam -->
                                        <div class="mb-3">
                                            <label for="peminjam_id" class="form-label">
                                                <i class="fas fa-user-friends me-1 text-primary"></i>
                                                Pilih Peminjam <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control select2 @error('peminjam_id') is-invalid @enderror" 
                                                    id="peminjam_id" 
                                                    name="peminjam_id" 
                                                    {{ $peminjaman->status != 'dipinjam' ? 'disabled' : '' }}
                                                    required>
                                                <option value="">-- Pilih Peminjam --</option>
                                                @foreach($peminjamList as $peminjam)
                                                    <option value="{{ $peminjam->id }}" 
                                                            {{ old('peminjam_id', $peminjaman->peminjam_id) == $peminjam->id ? 'selected' : '' }}>
                                                        {{ $peminjam->nama }} ({{ $peminjam->kode_peminjam }}) - {{ ucfirst($peminjam->tipe) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('peminjam_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Informasi Peminjam -->
                                        <div class="alert alert-info">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-title bg-primary text-white rounded-circle">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $peminjaman->peminjam->nama }}</h6>
                                                    <p class="mb-0">
                                                        Tipe: <strong>{{ ucfirst($peminjaman->peminjam->tipe) }}</strong><br>
                                                        Kode: <strong>{{ $peminjaman->peminjam->kode_peminjam }}</strong>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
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
                                        <!-- Pilih Inventaris -->
                                        <div class="mb-3">
                                            <label for="inventaris_id" class="form-label">
                                                <i class="fas fa-search me-1 text-primary"></i>
                                                Pilih Inventaris <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control select2 @error('inventaris_id') is-invalid @enderror" 
                                                    id="inventaris_id" 
                                                    name="inventaris_id" 
                                                    {{ $peminjaman->status != 'dipinjam' ? 'disabled' : '' }}
                                                    required>
                                                <option value="">-- Pilih Inventaris --</option>
                                                @foreach($inventarisList as $inventaris)
                                                    <option value="{{ $inventaris->id }}" 
                                                            data-stok="{{ $inventaris->stok }}"
                                                            {{ old('inventaris_id', $peminjaman->inventaris_id) == $inventaris->id ? 'selected' : '' }}>
                                                        {{ $inventaris->nama }} ({{ $inventaris->kode_inventaris }}) - Stok: {{ $inventaris->stok }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('inventaris_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Informasi Stok -->
                                        <div class="alert alert-info">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-title bg-info text-white rounded-circle">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $peminjaman->inventaris->nama }}</h6>
                                                    <p class="mb-0">
                                                        Stok saat ini: <strong>{{ $peminjaman->inventaris->stok }}</strong><br>
                                                        Kode: <strong>{{ $peminjaman->inventaris->kode_inventaris }}</strong>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Peminjaman -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-calendar-alt me-1"></i> Waktu Peminjaman</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tanggal Pinjam -->
                                        <div class="mb-3">
                                            <label for="tanggal_dipinjam" class="form-label">
                                                <i class="fas fa-calendar-day me-1 text-primary"></i>
                                                Tanggal Pinjam <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" 
                                                   class="form-control @error('tanggal_dipinjam') is-invalid @enderror" 
                                                   id="tanggal_dipinjam" 
                                                   name="tanggal_dipinjam" 
                                                   value="{{ old('tanggal_dipinjam', $peminjaman->tanggal_dipinjam) }}" 
                                                   {{ $peminjaman->status != 'dipinjam' ? 'readonly' : '' }}
                                                   required>
                                            @error('tanggal_dipinjam')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Waktu Pinjam -->
                                        <div class="mb-3">
                                            <label for="waktu_dipinjam" class="form-label">
                                                <i class="fas fa-clock me-1 text-primary"></i>
                                                Waktu Pinjam <span class="text-danger">*</span>
                                            </label>
                                            <input type="time" 
                                                   class="form-control @error('waktu_dipinjam') is-invalid @enderror" 
                                                   id="waktu_dipinjam" 
                                                   name="waktu_dipinjam" 
                                                   value="{{ old('waktu_dipinjam', $peminjaman->waktu_dipinjam) }}" 
                                                   {{ $peminjaman->status != 'dipinjam' ? 'readonly' : '' }}
                                                   required>
                                            @error('waktu_dipinjam')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Estimasi Pengembalian -->
                                        <div class="mb-3">
                                            <label for="estimasi_pengembalian" class="form-label">
                                                <i class="fas fa-calendar-check me-1 text-primary"></i>
                                                Estimasi Pengembalian
                                            </label>
                                            <input type="date" 
                                                   class="form-control @error('estimasi_pengembalian') is-invalid @enderror" 
                                                   id="estimasi_pengembalian" 
                                                   name="estimasi_pengembalian" 
                                                   value="{{ old('estimasi_pengembalian', $peminjaman->estimasi_pengembalian) }}"
                                                   {{ $peminjaman->status != 'dipinjam' ? 'readonly' : '' }}>
                                            @error('estimasi_pengembalian')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-clipboard-list me-1"></i> Detail Peminjaman</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Jumlah -->
                                        <div class="mb-3">
                                            <label for="jumlah" class="form-label">
                                                <i class="fas fa-hashtag me-1 text-primary"></i>
                                                Jumlah <span class="text-danger">*</span>
                                            </label>
                                            <input type="number" 
                                                   class="form-control @error('jumlah') is-invalid @enderror" 
                                                   id="jumlah" 
                                                   name="jumlah" 
                                                   value="{{ old('jumlah', $peminjaman->jumlah) }}" 
                                                   min="1" 
                                                   {{ $peminjaman->status != 'dipinjam' ? 'readonly' : '' }}
                                                   required>
                                            @error('jumlah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Status -->
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-flag me-1 text-primary"></i>
                                                Status
                                            </label>
                                            <div class="form-control bg-light">
                                                @if($peminjaman->status == 'dipinjam')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-hand-paper me-1"></i> Dipinjam
                                                    </span>
                                                @elseif($peminjaman->status == 'dikembalikan')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i> Dikembalikan
                                                    </span>
                                                @elseif($peminjaman->status == 'rusak')
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle me-1"></i> Rusak
                                                    </span>
                                                @else
                                                    <span class="badge bg-dark">
                                                        <i class="fas fa-question-circle me-1"></i> Hilang
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Catatan -->
                                        <div class="mb-3">
                                            <label for="catatan" class="form-label">
                                                <i class="fas fa-sticky-note me-1 text-primary"></i>
                                                Catatan
                                            </label>
                                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                                      id="catatan" 
                                                      name="catatan" 
                                                      rows="3"
                                                      {{ $peminjaman->status != 'dipinjam' ? 'readonly' : '' }}>{{ old('catatan', $peminjaman->catatan) }}</textarea>
                                            @error('catatan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                                    </a>
                                    <div>
                                        <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        @if($peminjaman->status == 'dipinjam')
                                            <button type="submit" class="btn btn-warning">
                                                <i class="fas fa-save me-1"></i> Update Data
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-calendar-plus me-1"></i>
                                Dibuat: {{ $peminjaman->created_at->format('d/m/Y H:i') }} oleh {{ $peminjaman->user->name ?? 'System' }}
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar-edit me-1"></i>
                                Terakhir diupdate: {{ $peminjaman->updated_at->format('d/m/Y H:i') }}
                            </small>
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
</style>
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

        // Check stock availability
        $('#inventaris_id, #jumlah').on('change keyup', function() {
            const inventarisSelect = $('#inventaris_id');
            const selectedOption = inventarisSelect.find('option:selected');
            const stok = parseInt(selectedOption.data('stok')) || 0;
            const jumlah = parseInt($('#jumlah').val()) || 0;
            
            if (inventarisSelect.val() && stok < jumlah) {
                alert('Peringatan: Stok tidak mencukupi! Stok tersedia: ' + stok);
            }
        });
    });
</script>
@endpush