@extends('layouts.template')

@section('title', 'Tambah Kategori')

@section('content')

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-folder-plus"></i> Tambah Kategori Baru</h2>
            <p>Isi form di bawah untuk menambahkan kategori produk</p>
        </div>
        
        <div class="form-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Oops! Ada yang salah.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i> Nama Kategori
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control" 
                           value="{{ old('name') }}" 
                           placeholder="Contoh: Kacamata Baca, Kacamata Hitam, dll"
                           required>
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection