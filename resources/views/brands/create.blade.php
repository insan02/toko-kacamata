@extends('layouts.template')

@section('title', 'Tambah Merek Baru')

@section('content')

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-plus-circle"></i> Tambah Merek Baru</h2>
            <p>Isi informasi merek produk di bawah ini</p>
        </div>
        
        <div class="form-body">
            {{-- Form di sini mengarah ke route 'store' --}}
            <form action="{{ route('brands.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i> Nama Merek
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           {{-- Tambahkan class 'is-invalid' jika ada error --}}
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           placeholder="Contoh: Ray-Ban, Oakley, Gucci, dll"
                           required>
                    
                    {{-- Tampilkan error validasi spesifik untuk 'name' --}}
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('brands.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Merek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
