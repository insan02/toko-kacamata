@extends('layouts.template')

@section('title', 'Kelola Merek')

@section('content')

<div class="page-header">
    <a href="{{ route('brands.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Merek
    </a>
</div>

<!-- Search Form -->
<div class="card" style="margin-bottom: 20px;">
    <form action="{{ route('brands.index') }}" method="GET" class="search-form">
        <div class="search-input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari merek..." 
                value="{{ $search ?? '' }}"
                style="flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px;"
            >
            <button type="submit" class="btn btn-primary" style="margin-left: 10px;">
                <i class="fas fa-search"></i> Cari
            </button>
            @if($search)
                <a href="{{ route('brands.index') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

@if($search)
    <div style="margin-bottom: 15px; color: #666;">
        <i class="fas fa-info-circle"></i> Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong>
        ({{ $brands->total() }} merek ditemukan)
    </div>
@endif

<div class="card">
    @if($brands->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Nama Merek</th>
                    <th style="width: 200px; text-align: center;">Jumlah Produk</th>
                    <th style="width: 280px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brands as $index => $brand)
                    <tr>
                        <td style="font-weight: 600; color: #4facfe;">
                            {{ ($brands->currentPage() - 1) * $brands->perPage() + $index + 1 }}
                        </td>
                        <td>
                            <div class="brand-name">{{ $brand->name }}</div>
                        </td>
                        <td style="text-align: center;">
                            <span class="brand-count">
                                <i class="fas fa-box"></i>
                                {{ $brand->products_count ?? 0 }} Produk
                            </span>
                        </td>
                        <td>
                            <div class="table-actions" style="justify-content: center;">
                                <a href="{{ route('brands.edit', $brand) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form id="delete-form-{{ $brand->id }}" 
                                    action="{{ route('brands.destroy', $brand) }}" 
                                    method="POST" 
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <button type="button" 
                                        class="btn btn-danger btn-sm delete-btn" 
                                        data-form-id="delete-form-{{ $brand->id }}"
                                        data-item-name="{{ $brand->name }}"
                                        data-item-type="merek"
                                        data-related-count="{{ $brand->products_count ?? 0 }}"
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
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $brands->links() }}
        </div>
    @else
        <div class="empty-state">
            @if($search)
                <i class="fas fa-search"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ditemukan merek dengan kata kunci "{{ $search }}"</p>
                <a href="{{ route('brands.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Semua Merek
                </a>
            @else
                <i class="fas fa-tags"></i>
                <h3>Belum Ada Merek</h3>
                <p>Mulai tambahkan merek untuk mengorganisir produk Anda</p>
                <a href="{{ route('brands.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Merek Pertama
                </a>
            @endif
        </div>
    @endif
</div>

@endsection