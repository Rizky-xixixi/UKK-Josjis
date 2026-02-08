@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Dashboard Inventaris</h1>
            <p class="text-muted">Ringkasan sistem manajemen inventaris</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Kategori
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['kategori'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-folder fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Sub Kategori
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['subKategori'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Inventaris
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['inventaris'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Inventaris Terbaru</h5>
                    <p class="text-muted">Item yang baru ditambahkan</p>
                </div>
                <div class="card-body">
                    @if($inventarisTerbaru->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Item</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Pembelian</th>
                                    <th>Ditambahkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inventarisTerbaru as $item)
                                <tr>
                                    <td><code>{{ $item->kode_inventaris }}</code></td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <small class="text-muted">{{ $item->subKategori->kategori->nama }}</small>
                                        <br><span class="badge bg-secondary">{{ $item->subKategori->nama }}</span>
                                    </td>
                                    <td>{{ $item->tanggal_pembelian_formatted }}</td>
                                    <td>{{ $item->tanggal_ditambahkan_short }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-box-open fa-2x mb-3"></i><br>
                            Belum ada inventaris
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection