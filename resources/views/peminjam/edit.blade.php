@extends('layouts.app')

@section('title', 'Edit Data Peminjam')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2 text-warning"></i>
                        Edit Data Peminjam
                    </h5>
                    <a href="{{ route('peminjam.show', $peminjam->id) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i> Detail
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('peminjam.update', $peminjam->id) }}" method="POST" id="formEditPeminjam">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Kode Peminjam -->
                                <div class="mb-3">
                                    <label for="kode_peminjam" class="form-label">
                                        <i class="fas fa-qrcode me-1 text-primary"></i>
                                        Kode Peminjam <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('kode_peminjam') is-invalid @enderror" 
                                           id="kode_peminjam" 
                                           name="kode_peminjam" 
                                           value="{{ old('kode_peminjam', $peminjam->kode_peminjam) }}" 
                                           required>
                                    @error('kode_peminjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Nama Lengkap -->
                                <div class="mb-3">
                                    <label for="nama" class="form-label">
                                        <i class="fas fa-user me-1 text-primary"></i>
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama', $peminjam->nama) }}" 
                                           required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Username -->
                                <div class="mb-3">
                                    <label for="username" class="form-label">
                                        <i class="fas fa-at me-1 text-primary"></i>
                                        Username <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">@</span>
                                        <input type="text" 
                                               class="form-control @error('username') is-invalid @enderror" 
                                               id="username" 
                                               name="username" 
                                               value="{{ old('username', $peminjam->username) }}" 
                                               required>
                                    </div>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- Tipe Peminjam -->
                                <div class="mb-3">
                                    <label for="tipe" class="form-label">
                                        <i class="fas fa-tag me-1 text-primary"></i>
                                        Tipe Peminjam <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control @error('tipe') is-invalid @enderror" 
                                            id="tipe" 
                                            name="tipe" 
                                            required>
                                        <option value="karyawan" {{ old('tipe', $peminjam->tipe) == 'karyawan' ? 'selected' : '' }}>
                                            Karyawan
                                        </option>
                                        <option value="kelas" {{ old('tipe', $peminjam->tipe) == 'kelas' ? 'selected' : '' }}>
                                            Kelas
                                        </option>
                                        <option value="lainnya" {{ old('tipe', $peminjam->tipe) == 'lainnya' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                    @error('tipe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-1 text-primary"></i>
                                        Email
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-at"></i></span>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $peminjam->email) }}">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- No Telepon -->
                                <div class="mb-3">
                                    <label for="no_telepon" class="form-label">
                                        <i class="fas fa-phone me-1 text-primary"></i>
                                        No. Telepon
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                                        <input type="tel" 
                                               class="form-control @error('no_telepon') is-invalid @enderror" 
                                               id="no_telepon" 
                                               name="no_telepon" 
                                               value="{{ old('no_telepon', $peminjam->no_telepon) }}">
                                    </div>
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">
                                        <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                        Alamat
                                    </label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" 
                                              name="alamat" 
                                              rows="3">{{ old('alamat', $peminjam->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('peminjam.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                                    </a>
                                    <div>
                                        <a href="{{ route('peminjam.show', $peminjam->id) }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fas fa-save me-1"></i> Update Data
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
                                Dibuat: {{ $peminjam->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar-edit me-1"></i>
                                Terakhir diupdate: {{ $peminjam->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection