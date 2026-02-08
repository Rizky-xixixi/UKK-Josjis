@extends('layouts.app')

@section('title', 'Tambah Peminjam Baru')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-plus me-2 text-primary"></i>
                        Tambah Peminjam Baru
                    </h5>
                    <a href="{{ route('peminjam.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('peminjam.store') }}" method="POST" id="formPeminjam">
                        @csrf
                        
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
                                           value="{{ old('kode_peminjam') }}" 
                                           required
                                           placeholder="Contoh: EMP001, CLS001">
                                    @error('kode_peminjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Kode unik untuk identifikasi peminjam</small>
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
                                           value="{{ old('nama') }}" 
                                           required
                                           placeholder="Masukkan nama lengkap">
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
                                               value="{{ old('username') }}" 
                                               required
                                               placeholder="username">
                                    </div>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Username untuk login sistem</small>
                                </div>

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
                                        <option value="">-- Pilih Tipe --</option>
                                        <option value="karyawan" {{ old('tipe') == 'karyawan' ? 'selected' : '' }}>
                                            Karyawan
                                        </option>
                                        <option value="kelas" {{ old('tipe') == 'kelas' ? 'selected' : '' }}>
                                            Kelas
                                        </option>
                                        <option value="lainnya" {{ old('tipe') == 'lainnya' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                    @error('tipe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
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
                                               value="{{ old('email') }}"
                                               placeholder="email@example.com">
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
                                               value="{{ old('no_telepon') }}"
                                               placeholder="0812-3456-7890">
                                    </div>
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">
                                        <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                        Alamat
                                    </label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" 
                                              name="alamat" 
                                              rows="4"
                                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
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
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="fas fa-redo me-1"></i> Reset Form
                                    </button>
                                    <div>
                                        <a href="{{ route('peminjam.index') }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> Simpan Data
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white text-muted">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Isi form dengan data yang valid. Field bertanda <span class="text-danger">*</span> wajib diisi.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function resetForm() {
        if(confirm('Apakah Anda yakin ingin mengosongkan semua field?')) {
            document.getElementById('formPeminjam').reset();
            // Reset select fields
            $('#tipe').val('').trigger('change');
        }
    }

    // Auto generate kode berdasarkan tipe
    document.getElementById('tipe').addEventListener('change', function() {
        const tipe = this.value;
        const kodeInput = document.getElementById('kode_peminjam');
        
        if(tipe && !kodeInput.value) {
            let prefix = '';
            switch(tipe) {
                case 'karyawan': prefix = 'EMP'; break;
                case 'kelas': prefix = 'CLS'; break;
                case 'lainnya': prefix = 'OTH'; break;
            }
            
            if(prefix) {
                const randomNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                kodeInput.value = prefix + randomNum;
            }
        }
    });
</script>
@endpush