@extends('layouts.template')

@section('title', 'Edit Merek')

@section('content')

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-tags"></i> Edit Merek</h2>
            <p>Perbarui informasi merek produk di bawah ini</p>
        </div>
        
        <div class="form-body">
            {{-- Menghapus blok $errors->any() agar konsisten dengan profile.blade --}}

            <form action="{{ route('brands.update', $brand) }}" 
                  method="POST" 
                  class="confirm-form"
                  data-confirm-title="Konfirmasi Update Merek"
                  data-confirm-message="Apakah Anda yakin ingin memperbarui merek ini?"
                  data-confirm-text="Ya, Perbarui">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i> Nama Merek
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $brand->name) }}" 
                           placeholder="Contoh: Ray-Ban, Oakley, Gucci, dll"
                           required>
                    
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('brands.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Perbarui Merek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
