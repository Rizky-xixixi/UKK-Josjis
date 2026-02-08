@extends('layouts.app')

@section('title', 'Edit Transaksi Stok')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2 text-warning"></i>
                        Edit Transaksi Stok
                    </h5>
                    <a href="{{ route('transaksi-stok.show', $transaksi->id) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i> Detail
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi-stok.update', $transaksi->id) }}" method="POST" id="formEditTransaksi">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Informasi Transaksi -->
                            <div class="col-md-6">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-1"></i> Informasi Transaksi</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tanggal Transaksi -->
                                        <div class="mb-3">
                                            <label for="tanggal_transaksi" class="form-label">
                                                <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                                Tanggal Transaksi <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" 
                                                   class="form-control @error('tanggal_transaksi') is-invalid @enderror" 
                                                   id="tanggal_transaksi" 
                                                   name="tanggal_transaksi" 
                                                   value="{{ old('tanggal_transaksi', $transaksi->created_at->format('Y-m-d')) }}" 
                                                   required>
                                            @error('tanggal_transaksi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Jenis Transaksi -->
                                        <div class="mb-3">
                                            <label for="jenis" class="form-label">
                                                <i class="fas fa-exchange-alt me-1 text-primary"></i>
                                                Jenis Transaksi <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control @error('jenis') is-invalid @enderror" 
                                                    id="jenis" 
                                                    name="jenis" 
                                                    required>
                                                <option value="masuk" {{ old('jenis', $transaksi->jenis) == 'masuk' ? 'selected' : '' }}>
                                                    Stok Masuk (Penambahan)
                                                </option>
                                                <option value="keluar" {{ old('jenis', $transaksi->jenis) == 'keluar' ? 'selected' : '' }}>
                                                    Stok Keluar (Pengurangan)
                                                </option>
                                                <option value="penyesuaian" {{ old('jenis', $transaksi->jenis) == 'penyesuaian' ? 'selected' : '' }}>
                                                    Penyesuaian Stok
                                                </option>
                                            </select>
                                            @error('jenis')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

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
                                                   value="{{ old('jumlah', $transaksi->jumlah) }}" 
                                                   min="1" 
                                                   required>
                                            @error('jumlah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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
                                                Inventaris
                                            </label>
                                            <input type="text" 
                                                   class="form-control bg-light" 
                                                   value="{{ $transaksi->inventaris->nama }} ({{ $transaksi->inventaris->kode_inventaris }})" 
                                                   readonly>
                                            <input type="hidden" name="inventaris_id" value="{{ $transaksi->inventaris_id }}">
                                            <small class="text-muted">
                                                Inventaris tidak dapat diubah. Buat transaksi baru untuk inventaris berbeda.
                                            </small>
                                        </div>

                                        <!-- Informasi Stok -->
                                        <div class="alert alert-info">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Informasi Stok</h6>
                                                    <p class="mb-0">
                                                        Stok saat ini: <strong>{{ $transaksi->inventaris->stok }}</strong><br>
                                                        Transaksi ini: 
                                                        <strong class="{{ $transaksi->jenis == 'masuk' ? 'text-success' : 'text-danger' }}">
                                                            {{ $transaksi->jenis == 'masuk' ? '+' : '-' }}{{ $transaksi->jumlah }}
                                                        </strong><br>
                                                        Kode: <strong>{{ $transaksi->inventaris->kode_inventaris }}</strong>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0"><i class="fas fa-file-alt me-1"></i> Keterangan Transaksi</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="keterangan" class="form-label">
                                                <i class="fas fa-sticky-note me-1 text-primary"></i>
                                                Keterangan / Alasan <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                                      id="keterangan" 
                                                      name="keterangan" 
                                                      rows="3" 
                                                      required>{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                                            @error('keterangan')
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
                                    <a href="{{ route('transaksi-stok.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                                    </a>
                                    <div>
                                        <a href="{{ route('transaksi-stok.show', $transaksi->id) }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fas fa-save me-1"></i> Update Transaksi
                                        </button>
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
                                Dibuat: {{ $transaksi->created_at->format('d/m/Y H:i') }} oleh {{ $transaksi->user->name ?? 'System' }}
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar-edit me-1"></i>
                                Terakhir diupdate: {{ $transaksi->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection