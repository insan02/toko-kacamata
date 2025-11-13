@extends('layouts.template')

@section('title', 'Tambah Produk')

@section('content')

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="form-layout">
        <!-- Left Column: Detail Produk -->
        <div>
            <div class="form-card">
                <div class="form-header">
                    <i class="fas fa-info-circle"></i>
                    <h3>Detail Produk</h3>
                </div>
                <div class="form-body">
                    <!-- 1. MEREK -->
                    <div class="form-group">
                        <label for="brand_id" class="form-label">
                            <i class="fas fa-tag"></i> Merek
                        </label>
                        <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Merek --</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- 2. NAMA PRODUK -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-glasses"></i> Nama Produk
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" 
                               placeholder="Contoh: Kacamata Ray-Ban Aviator"
                               required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- 3. KATEGORI -->
                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-list"></i> Kategori
                        </label>
                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- 4. HARGA -->
                    <div class="form-group">
                        <label for="price" class="form-label">
                            <i class="fas fa-money-bill-wave"></i> Harga (Rp)
                        </label>
                        <input type="number" 
                               name="price" 
                               id="price" 
                               class="form-control @error('price') is-invalid @enderror" 
                               value="{{ old('price') }}" 
                               min="1000" 
                               step="1000"
                               placeholder="Minimal Rp 1.000"
                               required>
                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <!-- DESKRIPSI -->
                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i> Deskripsi
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Masukkan deskripsi lengkap produk..." 
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Gambar -->
        <div>
            <!-- 5. GAMBAR UTAMA -->
            <div class="form-card" style="margin-bottom: 25px;">
                <div class="form-header">
                    <i class="fas fa-image"></i>
                    <h3>Gambar Utama</h3>
                </div>
                <div class="form-body">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="main_image" class="form-label">
                            <i class="fas fa-upload"></i> Upload Gambar
                        </label>
                        <input type="file" 
                               name="main_image" 
                               id="main_image" 
                               class="form-control @error('main_image') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg" 
                               required
                               onchange="previewMainImage(event)">
                        <p class="upload-info">
                            <i class="fas fa-info-circle"></i> Format: JPG, JPEG, PNG (Max: 2MB)
                        </p>
                        @error('main_image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <img id="main_image_preview" 
                             src="" 
                             alt="Preview" 
                             class="image-preview" 
                             style="display: none;">
                    </div>
                </div>
            </div>

            <!-- 6. GALERI PRODUK -->
            <div class="form-card">
                <div class="form-header">
                    <i class="fas fa-images"></i>
                    <h3>Galeri Produk (Opsional)</h3>
                </div>
                <div class="form-body">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">
                            <i class="fas fa-photo-video"></i> Tambah Gambar (Maks. 3 Foto)
                        </label>
                        
                        <div class="gallery-upload-area">
                            <input type="file" 
                                   id="gallery_input" 
                                   accept="image/jpeg,image/png,image/jpg" 
                                   style="display: none;"
                                   onchange="addGalleryImage(event)">
                            <button type="button" 
                                    class="btn btn-upload" 
                                    id="gallery_btn"
                                    onclick="document.getElementById('gallery_input').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Pilih Gambar
                            </button>
                        </div>

                        <div class="upload-hint">
                            <i class="fas fa-lightbulb"></i>
                            <span>Klik tombol "Pilih Gambar" untuk menambahkan foto (maksimal 3 foto)</span>
                        </div>

                        @error('gallery_images')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div id="gallery_preview_container" class="gallery-preview-container"></div>
                        
                        <div id="gallery_count" class="gallery-count" style="display: none;">
                            <i class="fas fa-images"></i>
                            <span id="count_text">0 gambar dipilih</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-actions" style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Produk
        </button>
    </div>

    <!-- Hidden container untuk menyimpan file gallery -->
    <div id="gallery_files_container"></div>
</form>

@endsection