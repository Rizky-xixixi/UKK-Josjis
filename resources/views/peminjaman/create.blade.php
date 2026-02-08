<!-- resources/views/peminjaman/create.blade.php -->
@extends('layouts.app')

@section('title', 'Tambah Peminjaman Baru')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-handshake me-2 text-primary"></i>
                        Form Peminjaman Baru
                    </h5>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
                        @csrf
                        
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
                                                    required>
                                                <option value="">-- Pilih Peminjam --</option>
                                                @foreach($peminjamList as $peminjam)
                                                    <option value="{{ $peminjam->id }}" 
                                                            data-tipe="{{ $peminjam->tipe }}"
                                                            {{ old('peminjam_id') == $peminjam->id ? 'selected' : '' }}>
                                                        {{ $peminjam->nama }} ({{ $peminjam->kode_peminjam }}) - {{ ucfirst($peminjam->tipe) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('peminjam_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Informasi Peminjam -->
                                        <div class="alert alert-info" id="peminjamInfo" style="display: none;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                                <div>
                                                    <h6 class="mb-1" id="peminjamNama">-</h6>
                                                    <p class="mb-0">
                                                        Tipe: <strong id="peminjamTipe">-</strong><br>
                                                        Kode: <strong id="peminjamKode">-</strong>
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
                                                    required>
                                                <option value="">-- Pilih Inventaris --</option>
                                                @foreach($inventarisList as $inventaris)
                                                    <option value="{{ $inventaris->id }}" 
                                                            data-stok="{{ $inventaris->stok }}"
                                                            data-kode="{{ $inventaris->kode_inventaris }}"
                                                            {{ old('inventaris_id') == $inventaris->id ? 'selected' : '' }}>
                                                        {{ $inventaris->nama }} ({{ $inventaris->kode_inventaris }}) - Stok: {{ $inventaris->stok }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('inventaris_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Informasi Stok -->
                                        <div class="alert alert-info" id="stokInfo" style="display: none;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                                <div>
                                                    <h6 class="mb-1" id="inventarisNama">-</h6>
                                                    <p class="mb-0">
                                                        Stok tersedia: <strong id="currentStok">0</strong><br>
                                                        Kode: <strong id="inventarisKode">-</strong>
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
                                                   value="{{ old('tanggal_dipinjam', $now->format('Y-m-d')) }}" 
                                                   required>
                                            @error('tanggal_dipinjam')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Waktu Pinjam -->
                                        <div class="mb-3">
                                            <label for="waktu_dipinjam" class="form-label">
                                                <i class="fas fa-clock me-1 text-primary"></i>
                                                Waktu Pinjam (WIB) <span class="text-danger">*</span>
                                            </label>
                                            <input type="time" 
                                                   class="form-control @error('waktu_dipinjam') is-invalid @enderror" 
                                                   id="waktu_dipinjam" 
                                                   name="waktu_dipinjam" 
                                                   value="{{ old('waktu_dipinjam', $now->format('H:i')) }}" 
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
                                                   value="{{ old('estimasi_pengembalian') }}">
                                            @error('estimasi_pengembalian')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Kosongkan jika tidak ada estimasi</small>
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
                                                   value="{{ old('jumlah', 1) }}" 
                                                   min="1" 
                                                   required>
                                            @error('jumlah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Jumlah inventaris yang dipinjam</small>
                                        </div>

                                        <!-- Peringatan Stok -->
                                        <div class="alert alert-warning" id="stokWarning" style="display: none;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Peringatan Stok Kurang!</h6>
                                                    <p class="mb-0" id="warningMessage">
                                                        Stok tidak mencukupi untuk peminjaman.
                                                    </p>
                                                </div>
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
                                                      placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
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
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="fas fa-redo me-1"></i> Reset Form
                                    </button>
                                    <div>
                                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-save me-1"></i> Simpan Peminjaman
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
                        Pastikan data sudah benar sebelum disimpan. Peminjaman akan mengurangi stok inventaris.
                    </small>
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

        // Update info when peminjam selected
        $('#peminjam_id').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                $('#peminjamInfo').show();
                $('#peminjamNama').text(selectedOption.text().split('(')[0].trim());
                $('#peminjamTipe').text(selectedOption.data('tipe'));
                $('#peminjamKode').text(selectedOption.text().match(/\(([^)]+)\)/)[1]);
            } else {
                $('#peminjamInfo').hide();
            }
        });

        // Update info when inventaris selected
        $('#inventaris_id, #jumlah').on('change keyup', function() {
            updateStokInfo();
        });

        function updateStokInfo() {
            const inventarisSelect = $('#inventaris_id');
            const selectedOption = inventarisSelect.find('option:selected');
            const stok = parseInt(selectedOption.data('stok')) || 0;
            const kode = selectedOption.data('kode') || '-';
            const nama = selectedOption.text().split('(')[0].trim();
            const jumlah = parseInt($('#jumlah').val()) || 0;
            
            if (inventarisSelect.val()) {
                $('#stokInfo').show();
                $('#inventarisNama').text(nama);
                $('#currentStok').text(stok);
                $('#inventarisKode').text(kode);
            } else {
                $('#stokInfo').hide();
            }
            
            // Check stock availability
            if (inventarisSelect.val() && stok < jumlah) {
                $('#stokWarning').show();
                $('#warningMessage').html(
                    `Stok tidak mencukupi!<br>
                    Stok tersedia: <strong>${stok}</strong><br>
                    Jumlah yang diminta: <strong>${jumlah}</strong><br>
                    <span class="text-danger">Kekurangan: <strong>${jumlah - stok}</strong></span>`
                );
                $('#submitBtn').prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary');
            } else {
                $('#stokWarning').hide();
                $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
            }
        }

        // Auto set estimasi pengembalian (+3 days)
        $('#tanggal_dipinjam').on('change', function() {
            const tanggalPinjam = $(this).val();
            if (tanggalPinjam && !$('#estimasi_pengembalian').val()) {
                const date = new Date(tanggalPinjam);
                date.setDate(date.getDate() + 3);
                const estimasi = date.toISOString().split('T')[0];
                $('#estimasi_pengembalian').val(estimasi);
            }
        });

        // Initial update
        updateStokInfo();
        if ($('#peminjam_id').val()) {
            $('#peminjam_id').trigger('change');
        }
    });

    function resetForm() {
        if(confirm('Apakah Anda yakin ingin mengosongkan semua field?')) {
            document.getElementById('formPeminjaman').reset();
            $('#peminjam_id, #inventaris_id').val('').trigger('change');
            $('#peminjamInfo').hide();
            $('#stokInfo').hide();
            $('#stokWarning').hide();
            $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
        }
    }
</script>
@endpush