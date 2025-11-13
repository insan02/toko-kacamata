@extends('layouts.template')

@section('title', 'Kelola Kategori')

@section('content')

<div class="page-header">
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

<!-- Search Form -->
<div class="card" style="margin-bottom: 20px;">
    <form action="{{ route('categories.index') }}" method="GET" class="search-form">
        <div class="search-input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari kategori..." 
                value="{{ $search ?? '' }}"
                style="flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px;"
            >
            <button type="submit" class="btn btn-primary" style="margin-left: 10px;">
                <i class="fas fa-search"></i> Cari
            </button>
            @if($search)
                <a href="{{ route('categories.index') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

@if($search)
    <div style="margin-bottom: 15px; color: #666;">
        <i class="fas fa-info-circle"></i> Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong>
        ({{ $categories->total() }} kategori ditemukan)
    </div>
@endif

<div class="card">
    @if($categories->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 200px; text-align: center;">Jumlah Produk</th>
                    <th style="width: 280px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $index => $category)
                    <tr>
                        <td style="font-weight: 600; color: #667eea;">
                            {{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}
                        </td>
                        <td>
                            <div class="category-name">{{ $category->name }}</div>
                        </td>
                        <td style="text-align: center;">
                            <span class="category-count">
                                <i class="fas fa-box"></i>
                                {{ $category->products_count ?? 0 }} Produk
                            </span>
                        </td>
                        <td>
                            <div class="table-actions" style="justify-content: center;">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form id="delete-form-{{ $category->id }}" 
                                    action="{{ route('categories.destroy', $category) }}" 
                                    method="POST" 
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <button type="button" 
                                        class="btn btn-danger btn-sm delete-btn" 
                                        data-form-id="delete-form-{{ $category->id }}"
                                        data-item-name="{{ $category->name }}"
                                        data-item-type="kategori"
                                        data-related-count="{{ $category->products_count }}"
                                        data-related-type="produk">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $categories->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            @if($search)
                <i class="fas fa-search"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ditemukan kategori dengan kata kunci "{{ $search }}"</p>
                <a href="{{ route('categories.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Semua Kategori
                </a>
            @else
                <i class="fas fa-folder-open"></i>
                <h3>Belum Ada Kategori</h3>
                <p>Mulai tambahkan kategori untuk mengorganisir produk Anda</p>
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori Pertama
                </a>
            @endif
        </div>
    @endif
</div>

@endsection