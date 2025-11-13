@extends('layouts.template')

@section('title', 'Dashboard')

@section('content')


<!-- Welcome Card -->
<div class="welcome-card">
    <h2>👋 Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p>Anda telah berhasil masuk ke dashboard admin</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $totalProducts }}</h3>
            <p>Total Produk</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-list"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $totalCategories }}</h3>
            <p>Total Kategori</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-tag"></i>
        </div>
        <div class="stat-content">
            <h3>{{ $totalBrands }}</h3>
            <p>Total Merek</p>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-clock"></i> Produk Terbaru
        </h3>
        <a href="{{ route('products.index') }}" class="btn-primary">
            <i class="fas fa-arrow-right"></i> Lihat Semua
        </a>
    </div>

    @if($recentProducts->count() > 0)
        <div style="overflow-x: auto;">
            <table class="recent-products-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Merek</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentProducts as $product)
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
                                <span class="badge badge-secondary">{{ $product->brand->name }}</span>
                            </td>
                            <td>
                                <span class="badge badge-primary">{{ $product->category->name }}</span>
                            </td>
                            <td>
                                <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <p>Belum ada produk yang ditambahkan</p>
        </div>
    @endif
</div>
@endsection