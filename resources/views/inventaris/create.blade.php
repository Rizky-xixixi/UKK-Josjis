@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Tambah Inventaris Baru</h1>
            <p class="text-muted">Isi form untuk menambahkan item inventaris</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('inventaris.store') }}" method="POST" enctype="multipart/form-data" id="inventarisForm">
                        @csrf
                        
                        <!-- Informasi Dasar -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label">Nama Inventaris <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama') }}" 
                                           placeholder="Contoh: Laptop Dell Latitude 5420" required>
                                    @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="kode_inventaris" class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_inventaris') is-invalid @enderror" 
                                           id="kode_inventaris" name="kode_inventaris" value="{{ old('kode_inventaris') }}" 
                                           placeholder="Contoh: INV-LT-001" maxlength="25" required>
                                    @error('kode_inventaris')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Maksimal 25 karakter</div>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori & Lokasi -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-tags me-2"></i>Kategori & Lokasi
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sub_kategori_id" class="form-label">Sub Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" name="sub_kategori_id" required>
                                        <option value="">Pilih Sub Kategori</option>
                                        @foreach($subKategoris as $group => $items)
                                            <optgroup label="{{ $group }}">
                                                @foreach($items as $subKategori)
                                                    <option value="{{ $subKategori->id }}">{{ $subKategori->nama }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('sub_kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lokasi_id" class="form-label">Lokasi</label>
                                    <select class="form-select @error('lokasi_id') is-invalid @enderror" 
                                            id="lokasi_id" name="lokasi_id">
                                        <option value="">Pilih Lokasi (Opsional)</option>
                                        @foreach($lokasis as $lokasi)
                                        <option value="{{ $lokasi->id }}" 
                                                {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                            {{ $lokasi->kode_ruangan }} - {{ $lokasi->nama_lokasi }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <a href="{{ route('lokasi.create') }}" target="_blank" class="text-decoration-none">
                                            <i class="fas fa-plus-circle"></i> Tambah lokasi baru
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal Pembelian -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-calendar-alt me-2"></i>Tanggal Pembelian
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tanggal_pembelian" class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_pembelian') is-invalid @enderror" 
                                           id="tanggal_pembelian" name="tanggal_pembelian" 
                                           value="{{ old('tanggal_pembelian') }}" required>
                                    @error('tanggal_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estimasi Usia</label>
                                    <div class="alert alert-light" id="usiaEstimation">
                                        <i class="fas fa-info-circle text-info"></i>
                                        <span class="ms-2">Pilih tanggal pembelian untuk estimasi usia</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-sticky-note me-2"></i>Keterangan
                            </h6>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Deskripsi & Spesifikasi</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="4" 
                                          placeholder="Deskripsi inventaris, spesifikasi, kondisi, penanggung jawab, dll.">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-image me-2"></i>Gambar Inventaris
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Upload Gambar</label>
                                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                                               id="gambar" name="gambar" accept="image/*">
                                        @error('gambar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Format: JPEG, PNG, JPG, GIF, SVG (Maksimal 2MB). Biarkan kosong jika tidak ingin menambahkan gambar.
                                        </div>
                                    </div>
                                    
                                    <!-- Preview gambar -->
                                    <div class="mt-2" id="gambar-preview" style="display: none;">
                                        <p class="text-muted small mb-1">Preview Gambar:</p>
                                        <div class="border rounded p-2 bg-light">
                                            <img id="preview-image" class="img-fluid rounded" style="max-height: 200px;">
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeImage()">
                                                    <i class="fas fa-trash"></i> Hapus Gambar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading"><i class="fas fa-lightbulb"></i> Tips Upload Gambar</h6>
                                        <ul class="mb-0 small">
                                            <li>Gunakan gambar dengan pencahayaan yang baik</li>
                                            <li>Pastikan objek inventaris terlihat jelas</li>
                                            <li>Ukuran optimal: 800x600 pixels</li>
                                            <li>Format PNG/JPG disarankan</li>
                                            <li>Gambar akan otomatis dibuat thumbnail</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center border-top pt-4">
                            <div>
                                <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('inventaris.index') }}" class="btn btn-light me-2">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> Simpan Inventaris
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('#sub_kategori_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Sub Kategori',
        allowClear: true,
        width: '100%'
    });

    $('#lokasi_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Lokasi (Opsional)',
        allowClear: true,
        width: '100%'
    });

    // Preview gambar saat upload
    $('#gambar').change(function(e) {
        const file = this.files[0];
        if (file) {
            // Validasi ukuran file
            if (file.size > 2 * 1024 * 1024) { // 2MB
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Maksimal ukuran file adalah 2MB.'
                });
                $(this).val('');
                return;
            }

            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'];
            if (!validTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Tidak Didukung',
                    text: 'Gunakan format: JPEG, PNG, JPG, GIF, atau SVG.'
                });
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-image').attr('src', e.target.result);
                $('#gambar-preview').show();
            }
            reader.readAsDataURL(file);
        }
    });

    // Hitung estimasi usia berdasarkan tanggal pembelian
    $('#tanggal_pembelian').change(function() {
        const selectedDate = new Date($(this).val());
        if (selectedDate.toString() !== 'Invalid Date') {
            const today = new Date();
            const ageInMonths = (today.getFullYear() - selectedDate.getFullYear()) * 12 + 
                               (today.getMonth() - selectedDate.getMonth());
            
            let status = '';
            let color = '';
            
            if (ageInMonths <= 6) {
                status = 'Baru (≤ 6 bulan)';
                color = 'success';
            } else if (ageInMonths <= 24) {
                status = 'Baik (7-24 bulan)';
                color = 'info';
            } else if (ageInMonths <= 60) {
                status = 'Perlu Perawatan (2-5 tahun)';
                color = 'warning';
            } else {
                status = 'Perlu Diganti (> 5 tahun)';
                color = 'danger';
            }
            
            $('#usiaEstimation').html(`
                <i class="fas fa-clock text-${color}"></i>
                <span class="ms-2">
                    Estimasi: <strong>${ageInMonths} bulan</strong> 
                    <span class="badge bg-${color} ms-2">${status}</span>
                </span>
            `);
        }
    });

    // Auto-generate kode inventaris berdasarkan nama
    $('#nama').on('blur', function() {
        if (!$('#kode_inventaris').val()) {
            const nama = $(this).val();
            if (nama.length > 3) {
                const prefix = nama.substring(0, 3).toUpperCase();
                const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                $('#kode_inventaris').val(`INV-${prefix}-${random}`);
            }
        }
    });

    // Form validation before submit
    $('#inventarisForm').submit(function(e) {
        const kode = $('#kode_inventaris').val();
        const nama = $('#nama').val();
        
        if (!kode || !nama) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Data Belum Lengkap',
                text: 'Harap isi semua field yang wajib diisi.'
            });
            return false;
        }
        
        // Disable submit button to prevent double click
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
    });
});

// Fungsi hapus gambar preview
function removeImage() {
    $('#gambar').val('');
    $('#gambar-preview').hide();
}

// Fungsi reset form
function resetForm() {
    removeImage();
    // Reset Select2
    $('#sub_kategori_id').val('').trigger('change');
    $('#lokasi_id').val('').trigger('change');
    // Reset usia estimation
    $('#usiaEstimation').html(`
        <i class="fas fa-info-circle text-info"></i>
        <span class="ms-2">Pilih tanggal pembelian untuk estimasi usia</span>
    `);
}
</script>
@endsection
@endsection