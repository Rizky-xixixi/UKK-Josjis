@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inventaris.index') }}">Inventaris</a></li>
                    <li class="breadcrumb-item active">{{ $inventari->nama }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center">
                <h1 class="h3 mb-0 text-gray-800">{{ $inventari->nama }}</h1>
                <div class="ms-3">
                    <code class="text-primary fs-5">{{ $inventari->kode_inventaris }}</code>
                </div>
                <div class="ms-2">
                    <a href="{{ route('inventaris.edit', $inventari) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Kiri: Detail -->
        <div class="col-lg-8">
            <!-- Card Informasi Utama -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="fas fa-info-circle text-primary me-2"></i>Detail Inventaris
                    </h6>
                    
                    <div class="row">
                        <!-- Gambar -->
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="text-center">
                                @if($inventari->gambar_url)
                                <img src="{{ $inventari->gambar_url }}" 
                                     alt="{{ $inventari->nama }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 250px; object-fit: contain; cursor: pointer;"
                                     onclick="showImage('{{ $inventari->gambar_url }}', '{{ $inventari->nama }}')">
                                <div class="mt-3">
                                    <button type="button" 
                                            class="btn btn-outline-primary btn-sm" 
                                            onclick="showImage('{{ $inventari->gambar_url }}', '{{ $inventari->nama }}')">
                                        <i class="fas fa-expand"></i> Lihat Full Size
                                    </button>
                                </div>
                                @else
                                <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center p-5">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Tidak ada gambar</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Detail Text -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Kode Inventaris</small>
                                    <p class="mb-0 fs-5"><code>{{ $inventari->kode_inventaris }}</code></p>
                                </div>
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Status</small>
                                    @php
                                        $usia = now()->diffInMonths($inventari->tanggal_pembelian);
                                        if ($usia <= 6) {
                                            $status = 'baru';
                                            $color = 'success';
                                            $icon = 'fa-bolt';
                                        } elseif ($usia <= 24) {
                                            $status = 'baik';
                                            $color = 'info';
                                            $icon = 'fa-check-circle';
                                        } elseif ($usia <= 60) {
                                            $status = 'perlu perawatan';
                                            $color = 'warning';
                                            $icon = 'fa-tools';
                                        } else {
                                            $status = 'perlu diganti';
                                            $color = 'danger';
                                            $icon = 'fa-exclamation-triangle';
                                        }
                                    @endphp
                                    <p class="mb-0">
                                        <span class="badge bg-{{ $color }} fs-6">
                                            <i class="fas {{ $icon }} me-1"></i>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Kategori</small>
                                    <p class="mb-0">
                                        <span class="badge bg-secondary">{{ $inventari->subKategori->kategori->nama }}</span>
                                        <span class="mx-1">→</span>
                                        <span class="badge bg-info">{{ $inventari->subKategori->nama }}</span>
                                    </p>
                                </div>
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Tanggal Pembelian</small>
                                    <p class="mb-0 fs-5">{{ $inventari->tanggal_pembelian_formatted }}</p>
                                    <small class="text-muted">{{ $inventari->tanggal_pembelian->diffForHumans() }}</small>
                                </div>
                            </div>

                            <!-- Lokasi -->
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <small class="text-muted d-block">Lokasi</small>
                                    @if($inventari->lokasi)
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="p-2 bg-light rounded">
                                            <i class="fas fa-map-marker-alt fa-lg text-danger"></i>
                                        </div>
                                        <div class="ms-3">
                                            <h6 class="mb-0">{{ $inventari->lokasi->nama_lokasi }}</h6>
                                            <div class="text-muted small">
                                                <code>{{ $inventari->lokasi->kode_ruangan }}</code>
                                                <span class="mx-2">•</span>
                                                <a href="{{ route('lokasi.show', $inventari->lokasi) }}" 
                                                   class="text-decoration-none">
                                                    <i class="fas fa-external-link-alt"></i> Lihat detail lokasi
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="alert alert-light py-2 mt-2">
                                        <i class="fas fa-question-circle"></i> Belum ditentukan lokasi
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Usia Inventaris -->
                            <div class="row">
                                <div class="col-12">
                                    <small class="text-muted d-block">Usia Inventaris</small>
                                    <div class="progress mt-2" style="height: 10px;">
                                        @php
                                            $usiaPersen = min(100, ($usia / 120) * 100);
                                            $progressColor = $color;
                                        @endphp
                                        <div class="progress-bar bg-{{ $progressColor }}" 
                                             style="width: {{ $usiaPersen }}%"
                                             role="progressbar" 
                                             aria-valuenow="{{ $usiaPersen }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">{{ $usia }} bulan</small>
                                        <small class="text-muted">({{ $inventari->tanggal_pembelian->format('M Y') }} - Sekarang)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    @if($inventari->keterangan)
                    <div class="mt-4">
                        <small class="text-muted d-block">Keterangan</small>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($inventari->keterangan)) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Card Timeline -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="fas fa-history text-info me-2"></i>Timeline
                    </h6>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="text-success mb-1">Ditambahkan ke Sistem</h6>
                                <p class="text-muted small mb-0">{{ $inventari->tanggal_ditambahkan_formatted }}</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="text-primary mb-1">Pembelian</h6>
                                <p class="text-muted small mb-0">{{ $inventari->tanggal_pembelian->format('d F Y') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="text-warning mb-1">Terakhir Diperbarui</h6>
                                <p class="text-muted small mb-0">{{ $inventari->updated_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Tambahan -->
        <div class="col-lg-4">
            <!-- Card Informasi Sistem -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="fas fa-database text-secondary me-2"></i>Informasi Sistem
                    </h6>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted">ID Database</span>
                            <code class="small">{{ $inventari->id }}</code>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted">Ditambahkan</span>
                            <span>{{ $inventari->tanggal_ditambahkan_short }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted">Diperbarui</span>
                            <span>{{ $inventari->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted">File Gambar</span>
                            <span>
                                @if($inventari->gambar)
                                <span class="badge bg-success">Ada</span>
                                @else
                                <span class="badge bg-light text-dark">Tidak ada</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Statistik Kategori -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="fas fa-chart-pie text-info me-2"></i>Statistik Kategori
                    </h6>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Total Item dalam Kategori Ini</small>
                        <h4 class="mb-0">{{ $inventari->subKategori->inventaris->count() }}</h4>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Persentase dari Total</small>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                @php
                                    $totalInventaris = \App\Models\Inventaris::count();
                                    $persentase = $totalInventaris > 0 ? ($inventari->subKategori->inventaris->count() / $totalInventaris) * 100 : 0;
                                @endphp
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: {{ $persentase }}%"></div>
                                </div>
                            </div>
                            <div class="ms-2">
                                <small class="text-muted">{{ number_format($persentase, 1) }}%</small>
                            </div>
                        </div>
                    </div>

                    <div>
                        <small class="text-muted d-block">Kategori Lainnya</small>
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            @php
                                $kategorisLain = \App\Models\SubKategori::where('kategori_id', $inventari->subKategori->kategori_id)
                                    ->where('id', '!=', $inventari->subKategori->id)
                                    ->take(3)
                                    ->get();
                            @endphp
                            @foreach($kategorisLain as $kategoriLain)
                            <a href="{{ route('inventaris.index', ['sub_kategori_id' => $kategoriLain->id]) }}" 
                               class="badge bg-light text-dark text-decoration-none">
                                {{ $kategoriLain->nama }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Action -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="fas fa-cogs text-warning me-2"></i>Aksi
                    </h6>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('inventaris.edit', $inventari) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Inventaris
                        </a>
                        
                        <form action="{{ route('inventaris.destroy', $inventari) }}" method="POST" 
                              id="deleteForm" class="d-grid">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                <i class="fas fa-trash"></i> Hapus Inventaris
                            </button>
                        </form>
                        
                        <div class="btn-group" role="group">
                            <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list"></i> Daftar Inventaris
                            </a>
                            <a href="{{ route('inventaris.create') }}" class="btn btn-outline-primary">
                                <i class="fas fa-plus"></i> Tambah Baru
                            </a>
                        </div>

                        <!-- Quick Links -->
                        <div class="mt-3 pt-3 border-top">
                            <h6 class="text-muted mb-2">Tautan Cepat</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @if($inventari->lokasi)
                                <a href="{{ route('lokasi.show', $inventari->lokasi) }}" 
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-map-marker-alt"></i> Lokasi
                                </a>
                                @endif
                                <a href="{{ route('sub-kategori.show', $inventari->subKategori) }}" 
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-tag"></i> Sub Kategori
                                </a>
                                <button class="btn btn-sm btn-outline-warning" onclick="printPage()">
                                    <i class="fas fa-print"></i> Cetak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk gambar besar -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" class="img-fluid rounded" id="modal-image">
            </div>
            <div class="modal-footer">
                <a href="" class="btn btn-outline-primary" id="download-btn" target="_blank">
                    <i class="fas fa-download"></i> Download
                </a>
                <button type="button" class="btn btn-outline-secondary" onclick="printImage()">
                    <i class="fas fa-print"></i> Cetak
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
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
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
}
.timeline-content {
    padding-left: 10px;
}
.progress {
    border-radius: 10px;
}
.progress-bar {
    border-radius: 10px;
}
</style>
@endsection

@section('scripts')
<script>
// Fungsi untuk menampilkan gambar di modal
function showImage(imageUrl, title) {
    $('#modal-image').attr('src', imageUrl);
    $('#imageModalTitle').text(title);
    $('#download-btn').attr('href', imageUrl);
    $('#imageModal').modal('show');
}

// Fungsi konfirmasi hapus
function confirmDelete() {
    Swal.fire({
        title: 'Hapus Inventaris?',
        text: "Inventaris {{ $inventari->nama }} akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Sedang menghapus inventaris',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit form
            $('#deleteForm').submit();
        }
    });
}

// Fungsi print page
function printPage() {
    window.print();
}

// Fungsi print image
function printImage() {
    const imageUrl = $('#modal-image').attr('src');
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Cetak Gambar Inventaris</title>
            <style>
                body { 
                    margin: 0; 
                    padding: 20px; 
                    text-align: center;
                    font-family: Arial, sans-serif;
                }
                img { 
                    max-width: 100%; 
                    height: auto; 
                    border: 1px solid #ddd;
                    border-radius: 5px;
                }
                .header { 
                    margin-bottom: 20px; 
                    text-align: left;
                    border-bottom: 2px solid #333;
                    padding-bottom: 10px;
                }
                .info { 
                    text-align: left; 
                    margin: 20px 0;
                    font-size: 14px;
                }
                @media print {
                    .no-print { display: none; }
                    @page { margin: 0.5cm; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Gambar Inventaris: {{ $inventari->nama }}</h2>
                <div class="info">
                    <p><strong>Kode:</strong> {{ $inventari->kode_inventaris }}</p>
                    <p><strong>Tanggal:</strong> {{ date('d/m/Y H:i') }}</p>
                </div>
            </div>
            <img src="${imageUrl}" alt="{{ $inventari->nama }}">
            <div class="no-print" style="margin-top: 20px;">
                <button onclick="window.print()" style="padding: 10px 20px;">Cetak</button>
                <button onclick="window.close()" style="padding: 10px 20px; margin-left: 10px;">Tutup</button>
            </div>
            <script>
                window.onload = function() {
                    window.print();
                }
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

// Auto-refresh usia setiap menit
setInterval(function() {
    const usiaElement = document.querySelector('.progress-bar');
    if (usiaElement) {
        // Update usia in months
        const createdDate = new Date('{{ $inventari->tanggal_pembelian->format("Y-m-d") }}');
        const now = new Date();
        const usia = (now.getFullYear() - createdDate.getFullYear()) * 12 + 
                     (now.getMonth() - createdDate.getMonth());
        
        // Update progress bar
        const usiaPersen = Math.min(100, (usia / 120) * 100);
        usiaElement.style.width = usiaPersen + '%';
        usiaElement.setAttribute('aria-valuenow', usiaPersen);
        
        // Update text
        const usiaText = document.querySelector('.progress + .d-flex .text-muted:first-child');
        if (usiaText) {
            usiaText.textContent = usia + ' bulan';
        }
    }
}, 60000); // Update every minute
</script>
@endsection
@endsection