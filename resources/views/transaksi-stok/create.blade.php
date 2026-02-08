@extends('layouts.app')

@section('title', 'Tambah Transaksi Stok')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        Tambah Transaksi Stok
                    </h5>
                    <a href="{{ route('transaksi-stok.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi-stok.store') }}" method="POST" id="formTransaksi">
                        @csrf
                        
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
                                                   value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" 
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
                                                <option value="">-- Pilih Jenis --</option>
                                                <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>
                                                    Stok Masuk (Penambahan)
                                                </option>
                                                <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>
                                                    Stok Keluar (Pengurangan)
                                                </option>
                                                <option value="penyesuaian" {{ old('jenis') == 'penyesuaian' ? 'selected' : '' }}>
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
                                                   value="{{ old('jumlah', 1) }}" 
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
                                                    <h6 class="mb-1">Informasi Stok</h6>
                                                    <p class="mb-0">
                                                        Stok tersedia: <strong id="currentStok">0</strong><br>
                                                        Kode: <strong id="inventarisKode">-</strong>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Peringatan Stok Kurang -->
                                        <div class="alert alert-warning" id="stokWarning" style="display: none;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Peringatan Stok Kurang!</h6>
                                                    <p class="mb-0" id="warningMessage">
                                                        Stok tidak mencukupi untuk transaksi keluar.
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
                                                      required
                                                      placeholder="Jelaskan alasan transaksi stok ini">{{ old('keterangan') }}</textarea>
                                            @error('keterangan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">
                                                Contoh: Pembelian baru, kerusakan, penyesuaian fisik, dll.
                                            </small>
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
                                        <a href="{{ route('transaksi-stok.index') }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-save me-1"></i> Simpan Transaksi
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
                        Pastikan data yang dimasukkan sudah benar. Transaksi stok akan mempengaruhi ketersediaan inventaris.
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
            placeholder: "Cari inventaris...",
            allowClear: true,
            width: '100%'
        });

        // Update stok info when inventaris selected
        $('#inventaris_id, #jenis, #jumlah').on('change keyup', function() {
            updateStokInfo();
        });

        function updateStokInfo() {
            const inventarisSelect = $('#inventaris_id');
            const selectedOption = inventarisSelect.find('option:selected');
            const stok = parseInt(selectedOption.data('stok')) || 0;
            const kode = selectedOption.data('kode') || '-';
            const jenis = $('#jenis').val();
            const jumlah = parseInt($('#jumlah').val()) || 0;
            
            // Update info
            $('#currentStok').text(stok);
            $('#inventarisKode').text(kode);
            
            if (inventarisSelect.val()) {
                $('#stokInfo').show();
            } else {
                $('#stokInfo').hide();
            }
            
            // Check stock availability for "keluar" transactions
            if (jenis === 'keluar' && stok < jumlah) {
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

        // Initial update
        updateStokInfo();
    });

    function resetForm() {
        if(confirm('Apakah Anda yakin ingin mengosongkan semua field?')) {
            document.getElementById('formTransaksi').reset();
            $('#inventaris_id').val('').trigger('change');
            $('#stokInfo').hide();
            $('#stokWarning').hide();
            $('#submitBtn').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
        }
    }
</script>
@endpush