@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0 text-gray-800">Tambah Lokasi Baru</h1>
            <p class="text-muted">Isi form untuk menambahkan lokasi inventaris</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('lokasi.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama_lokasi" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_lokasi') is-invalid @enderror" 
                                   id="nama_lokasi" name="nama_lokasi" 
                                   value="{{ old('nama_lokasi') }}" 
                                   placeholder="Contoh: Ruang Server, Lab Komputer, Gudang" required>
                            @error('nama_lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kode_ruangan" class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_ruangan') is-invalid @enderror" 
                                   id="kode_ruangan" name="kode_ruangan" 
                                   value="{{ old('kode_ruangan') }}" 
                                   placeholder="Contoh: RS-01, LAB-02, GDG-01" 
                                   maxlength="50" required>
                            @error('kode_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Kode unik untuk identifikasi ruangan</div>
                        </div>

                        <div class="mb-4">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      id="keterangan" name="keterangan" rows="4" 
                                      placeholder="Deskripsi lokasi, penanggung jawab, kapasitas, dll.">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection