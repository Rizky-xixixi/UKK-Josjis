@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Edit Inventaris</h1>
            <p class="text-muted">Perbarui informasi inventaris</p>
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
                    <form action="{{ route('inventaris.update', $inventari) }}" method="POST" enctype="multipart/form-data" id="inventarisForm">
                        @csrf @method('PUT')
                        
                        <!-- Informasi Dasar -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Informasi Dasar
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label">Nama Inventaris <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama', $inventari->nama) }}" required>
                                    @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="kode_inventaris" class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_inventaris') is-invalid @enderror" 
                                           id="kode_inventaris" name="kode_inventaris" 
                                           value="{{ old('kode_inventaris', $inventari->kode_inventaris) }}" 
                                           maxlength="25" required>
                                    @error('kode_inventaris')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                                {{ old('lokasi_id', $inventari->lokasi_id) == $lokasi->id ? 'selected' : '' }}>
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
                                           value="{{ old('tanggal_pembelian', $inventari->tanggal_pembelian->format('Y-m-d')) }}" required>
                                    @error('tanggal_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estimasi Usia</label>
                                    <div class="alert alert-light" id="usiaEstimation">
                                        @php
                                            $usia = now()->diffInMonths($inventari->tanggal_pembelian);
                                            if ($usia <= 6) {
                                                $status = 'Baru (≤ 6 bulan)';
                                                $color = 'success';
                                            } elseif ($usia <= 24) {
                                                $status = 'Baik (7-24 bulan)';
                                                $color = 'info';
                                            } elseif ($usia <= 60) {
                                                $status = 'Perlu Perawatan (2-5 tahun)';
                                                $color = 'warning';
                                            } else {
                                                $status = 'Perlu Diganti (> 5 tahun)';
                                                $color = 'danger';
                                            }
                                        @endphp
                                        <i class="fas fa-clock text-{{ $color }}"></i>
                                        <span class="ms-2">
                                            Estimasi: <strong>{{ $usia }} bulan</strong> 
                                            <span class="badge bg-{{ $color }} ms-2">{{ $status }}</span>
                                        </span>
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
                                          id="keterangan" name="keterangan" rows="4">{{ old('keterangan', $inventari->keterangan) }}</textarea>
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
                                    <!-- Gambar saat ini -->
                                    @if($inventari->gambar)
                                    <div class="mb-3">
                                        <label class="form-label">Gambar Saat Ini</label>
                                        <div class="border rounded p-3 bg-light">
                                            <div class="d-flex align-items-start gap-3">
                                                <div class="text-center">
                                                    <img src="{{ $inventari->gambar_url }}" 
                                                         class="img-thumbnail" 
                                                         style="max-height: 150px; object-fit: contain;">
                                                    <div class="mt-2">
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary" 
                                                                onclick="showCurrentImage()">
                                                            <i class="fas fa-expand"></i> Lihat Full
                                                        </button>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="hapus_gambar" id="hapus_gambar" value="1">
                                                        <label class="form-check-label text-danger" for="hapus_gambar">
                                                            <i class="fas fa-trash"></i> Hapus gambar ini
                                                        </label>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <i class="fas fa-info-circle"></i> Centang untuk menghapus gambar saat ini
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="alert alert-info py-2">
                                        <i class="fas fa-info-circle"></i> Belum ada gambar untuk inventaris ini.
                                    </div>
                                    @endif
                                    
                                    <!-- Upload gambar baru -->
                                    <div class="mt-3">
                                        <label class="form-label">Unggah Gambar Baru</label>
                                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                                               id="gambar" name="gambar" accept="image/*">
                                        @error('gambar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Biarkan kosong jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF, SVG (Maksimal 2MB)
                                        </div>
                                    </div>
                                    
                                    <!-- Preview gambar baru -->
                                    <div class="mt-2" id="gambar-preview" style="display: none;">
                                        <p class="text-muted small mb-1">Preview Gambar Baru:</p>
                                        <div class="border rounded p-2 bg-light">
                                            <img id="preview-image" class="img-fluid rounded" style="max-height: 150px;">
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeNewImage()">
                                                    <i class="fas fa-trash"></i> Hapus Gambar Baru
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-warning">
                                        <h6 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Perhatian</h6>
                                        <ul class="mb-0 small">
                                            <li>Mengganti gambar akan menghapus gambar lama secara permanen</li>
                                            <li>Thumbnail juga akan diganti secara otomatis</li>
                                            <li>Ukuran file maksimal 2MB</li>
                                            <li>Format yang didukung: JPEG, PNG, JPG, GIF, SVG</li>
                                            @if($inventari->gambar)
                                            <li>Gambar saat ini: <code>{{ $inventari->gambar }}</code></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center border-top pt-4">
                            <div>
                                <a href="{{ route('inventaris.show', $inventari) }}" class="btn btn-outline-info me-2">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('inventaris.index') }}" class="btn btn-light me-2">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> Perbarui Inventaris
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk gambar saat ini -->
<div class="modal fade" id="currentImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gambar Saat Ini</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ $inventari->gambar_url }}" class="img-fluid rounded" id="current-modal-image">
            </div>
            <div class="modal-footer">
                <a href="{{ $inventari->gambar_url }}" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-external-link-alt"></i> Buka di Tab Baru
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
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

    // Preview gambar baru saat upload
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
                
                // Uncheck hapus gambar jika ada gambar baru
                $('#hapus_gambar').prop('checked', false);
            }
            reader.readAsDataURL(file);
        }
    });

    // Saat checkbox hapus gambar dicentang
    $('#hapus_gambar').change(function() {
        if ($(this).is(':checked')) {
            $('#gambar').val('');
            $('#gambar-preview').hide();
            Swal.fire({
                icon: 'warning',
                title: 'Gambar Akan Dihapus',
                text: 'Gambar saat ini akan dihapus saat Anda menyimpan perubahan.',
                timer: 2000,
                showConfirmButton: false
            });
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
        
        // Konfirmasi sebelum submit
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Perubahan',
            text: "Apakah Anda yakin ingin memperbarui data inventaris ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Perbarui!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Disable submit button to prevent double click
                $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
                $(this).unbind('submit').submit();
            }
        });
    });
});

// Fungsi hapus gambar baru
function removeNewImage() {
    $('#gambar').val('');
    $('#gambar-preview').hide();
}

// Fungsi tampilkan gambar saat ini di modal
function showCurrentImage() {
    $('#currentImageModal').modal('show');
}
</script>
@endsection
@endsection