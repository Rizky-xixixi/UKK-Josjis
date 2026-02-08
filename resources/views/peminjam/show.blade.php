@extends('layouts.app')

@section('title', 'Detail Peminjam')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>
                        Detail Peminjam
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div class="avatar-circle bg-primary mb-3">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                            <h4>{{ $peminjam->nama }}</h4>
                            <span class="badge bg-primary">{{ $peminjam->kode_peminjam }}</span>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Username</th>
                                    <td>{{ $peminjam->username }}</td>
                                </tr>
                                <tr>
                                    <th>Tipe</th>
                                    <td>
                                        @php
                                            $badgeColor = [
                                                'karyawan' => 'bg-success',
                                                'kelas' => 'bg-info',
                                                'lainnya' => 'bg-secondary'
                                            ][$peminjam->tipe];
                                        @endphp
                                        <span class="badge {{ $badgeColor }}">{{ ucfirst($peminjam->tipe) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>
                                        @if($peminjam->email)
                                            <i class="fas fa-envelope me-2"></i>{{ $peminjam->email }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>No. Telepon</th>
                                    <td>
                                        @if($peminjam->no_telepon)
                                            <i class="fas fa-phone me-2"></i>{{ $peminjam->no_telepon }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $peminjam->alamat ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Terdaftar</th>
                                    <td>{{ $peminjam->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('peminjam.edit', $peminjam) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <!-- History Peminjaman -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Riwayat Peminjaman
                    </h6>
                </div>
                <div class="card-body">
                    @if($peminjam->peminjaman && $peminjam->peminjaman->count() > 0)
                        <div class="list-group">
                            @foreach($peminjam->peminjaman->take(5) as $pinjam)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">{{ $pinjam->created_at->format('d/m/Y') }}</small>
                                    <span class="badge bg-{{ $pinjam->status == 'dipinjam' ? 'warning' : ($pinjam->status == 'dikembalikan' ? 'success' : 'danger') }}">
                                        {{ $pinjam->status }}
                                    </span>
                                </div>
                                <small>{{ $pinjam->inventaris->nama ?? '-' }}</small>
                            </div>
                            @endforeach
                        </div>
                        @if($peminjam->peminjaman->count() > 5)
                            <div class="text-center mt-2">
                                <a href="{{ route('peminjaman.index') }}?search={{ $peminjam->nama }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center mb-0">Belum ada riwayat peminjaman</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
</style>
@endpush