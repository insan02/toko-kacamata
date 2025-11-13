@extends('layouts.template')

@section('title', 'Kelola Produk')

@section('content')

<div class="page-header">
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

<!-- Search & Filter Form -->
<div class="card" style="margin-bottom: 20px;">
    <form action="{{ route('products.index') }}" method="GET" class="search-form">
        <div class="search-filter-group">
            <!-- Search Input -->
            <div style="flex: 1;">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Cari produk..." 
                    value="{{ $search ?? '' }}"
                    style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px;"
                >
            </div>
            
            <!-- Category Filter -->
            <div style="min-width: 180px;">
                <select 
                    name="category" 
                    class="form-control"
                    style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Brand Filter -->
            <div style="min-width: 180px;">
                <select 
                    name="brand" 
                    class="form-control"
                    style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Semua Merek</option>
                    @foreach($brands as $br)
                        <option value="{{ $br->id }}" {{ $brand == $br->id ? 'selected' : '' }}>
                            {{ $br->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Buttons -->
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
            
            @if($search || $category || $brand)
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

@if($search || $category || $brand)
    <div style="margin-bottom: 15px; color: #666;">
        <i class="fas fa-info-circle"></i> 
        @if($search)
            Pencarian: <strong>"{{ $search }}"</strong>
        @endif
        @if($category)
            @php
                $selectedCategory = $categories->firstWhere('id', $category);
            @endphp
            @if($selectedCategory)
                | Kategori: <strong>{{ $selectedCategory->name }}</strong>
            @endif
        @endif
        @if($brand)
            @php
                $selectedBrand = $brands->firstWhere('id', $brand);
            @endphp
            @if($selectedBrand)
                | Merek: <strong>{{ $selectedBrand->name }}</strong>
            @endif
        @endif
        | <strong>{{ $products->total() }}</strong> produk ditemukan
    </div>
@endif

<div class="card">
    @if($products->count() > 0)
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 120px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th style="width: 150px;">Merek</th>
                        <th style="width: 150px;">Kategori</th>
                        <th style="width: 150px;">Harga</th>
                        <th style="width: 220px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="product-thumb-container">
                                    <img src="{{ Storage::url($product->main_image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="product-thumb">
                                    @if($product->galleries->count() > 0)
                                        <span class="product-gallery-badge">
                                            <i class="fas fa-images"></i>
                                            +{{ $product->galleries->count() }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="product-name">{{ $product->name }}</div>
                            </td>
                            <td>
                                <span class="badge badge-brand">
                                    <i class="fas fa-tag"></i>
                                    {{ $product->brand->name }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-category">
                                    <i class="fas fa-list"></i>
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td>
                                <span class="product-price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions" style="justify-content: center;">
                                    <a href="{{ route('products.edit', $product) }}" 
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form id="delete-form-product-{{ $product->id }}" 
                                        action="{{ route('products.destroy', $product) }}" 
                                        method="POST" 
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm delete-btn" 
                                            data-form-id="delete-form-product-{{ $product->id }}"
                                            data-item-name="{{ $product->name }}"
                                            data-item-type="produk"
                                            data-related-count="{{ $product->galleries_count }}"
                                            data-related-type="galeri">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            @if($search || $category || $brand)
                <i class="fas fa-search"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ditemukan produk dengan filter yang dipilih</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Semua Produk
                </a>
            @else
                <i class="fas fa-box-open"></i>
                <h3>Belum Ada Produk</h3>
                <p>Mulai tambahkan produk untuk ditampilkan di toko Anda</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Produk Pertama
                </a>
            @endif
        </div>
    @endif
</div>

@endsection