@extends('layouts.template')

@section('title', 'Edit Produk')

@section('content')

<form action="{{ route('products.update', $product) }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="confirm-form"
      data-confirm-title="Konfirmasi Update Produk"
      data-confirm-message="Apakah Anda yakin ingin memperbarui produk ini beserta galeri dan gambar utamanya?"
      data-confirm-text="Ya, Perbarui">
    @csrf
    @method('PATCH')
    
    <!-- Hidden field untuk menyimpan ID galeri yang akan dihapus -->
    <input type="hidden" name="deleted_galleries" id="deleted_galleries" value="">
    
    <div class="form-layout">
        <!-- Left Column: Detail Produk -->
        <div>
            <div class="form-card">
                <div class="form-header">
                    <i class="fas fa-edit"></i>
                    <h3>Edit Detail Produk</h3>
                </div>
                <div class="form-body">
                    <!-- 1. MEREK -->
                    <div class="form-group">
                        <label for="brand_id" class="form-label">
                            <i class="fas fa-tag"></i> Merek
                        </label>
                        <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror" required>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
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
                               value="{{ old('name', $product->name) }}" 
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
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                               value="{{ old('price', $product->price) }}" 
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
                                  required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Galeri Produk (Existing) -->
            <div class="form-card" style="margin-top: 25px;">
                <div class="form-header">
                    <i class="fas fa-images"></i>
                    <h3>Galeri Produk</h3>
                </div>
                <div class="form-body">
                    @if($product->galleries->count() > 0)
                        <div class="gallery-grid" id="existing-gallery">
                            @foreach($product->galleries as $gallery)
                                <div class="gallery-item" id="gallery-{{ $gallery->id }}" data-gallery-id="{{ $gallery->id }}">
                                    <img src="{{ Storage::url($gallery->image_path) }}" alt="Gallery Image">
                                    <button type="button" 
                                            class="gallery-delete-btn" 
                                            onclick="markGalleryForDeletion({{ $gallery->id }})">
                                        <i class="fas fa-trash"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-gallery" id="empty-gallery-message">
                            <i class="fas fa-images"></i>
                            <p>Belum ada galeri foto</p>
                        </div>
                    @endif

                    <div class="divider"></div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">
                            <i class="fas fa-photo-video"></i> Tambah Gambar Baru (Maks. 3 Foto Total)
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
                            <span>Klik tombol "Pilih Gambar" untuk menambahkan foto (maksimal 3 foto total)</span>
                        </div>

                        @error('gallery_images')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div id="gallery_preview_container" class="gallery-preview-container"></div>
                        
                        <div id="new_gallery_count" class="gallery-count" style="display: none;">
                            <i class="fas fa-images"></i>
                            <span id="new_count_text">0 gambar baru dipilih</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Gambar Utama -->
        <div>
            <!-- 5. GAMBAR UTAMA -->
            <div class="form-card">
                <div class="form-header">
                    <i class="fas fa-image"></i>
                    <h3>Gambar Utama</h3>
                </div>
                <div class="form-body">
                    <div class="form-group" style="margin-bottom: 0;">
                        <div class="current-image-label">
                            <i class="fas fa-photo-video"></i>
                            <span>Gambar Saat Ini:</span>
                        </div>
                        <img src="{{ Storage::url($product->main_image) }}" 
                             alt="{{ $product->name }}" 
                             class="image-preview" 
                             style="display: block;">
                        
                        <div class="divider"></div>
                        
                        <label for="main_image" class="form-label">
                            <i class="fas fa-upload"></i> Ganti Gambar (Opsional)
                        </label>
                        <input type="file" 
                               name="main_image" 
                               id="main_image" 
                               class="form-control @error('main_image') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg"
                               onchange="previewMainImage(event)">
                        <p class="upload-info">
                            <i class="fas fa-info-circle"></i> Format: JPG, JPEG, PNG (Max: 2MB)
                        </p>
                        @error('main_image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <img id="main_image_preview" 
                             src="" 
                             alt="Preview Baru" 
                             class="image-preview" 
                             style="display: none;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions" style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Batal
        </a>
        <button type="submit" class="btn btn-warning">
            <i class="fas fa-sync-alt"></i> Update Produk
        </button>
    </div>


    <!-- Hidden container untuk menyimpan file gallery baru -->
    <div id="gallery_files_container"></div>
</form>

@endsection