@extends('layouts.template')

@section('title', 'Edit Kategori')

@section('content')

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-edit"></i> Edit Kategori</h2>
            <p>Perbarui informasi kategori produk di bawah ini</p>
        </div>
        
        <div class="form-body">
            {{-- Menghapus blok $errors->any() agar konsisten dengan brand dan profile.blade --}}

            <form action="{{ route('categories.update', $category) }}" 
                  method="POST" 
                  class="confirm-form"
                  data-confirm-title="Konfirmasi Update Kategori"
                  data-confirm-message="Apakah Anda yakin ingin memperbarui kategori ini?"
                  data-confirm-text="Ya, Perbarui">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i> Nama Kategori
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $category->name) }}" 
                           placeholder="Contoh: Kacamata Baca, Kacamata Hitam, dll"
                           required>
                    
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i> Perbarui Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
