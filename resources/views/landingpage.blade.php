<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($product) ? $product->name : 'Kacamata Aziz' }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/lgkacamata.png') }}" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/landingpage.css') }}">

</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <img src="{{ asset('assets/img/lgkacamata.png') }}" alt="Logo Kacamata" style="height:40px; width:auto; vertical-align:middle;">
                Kacamata Aziz
            </div>

            <nav>
                <ul class="nav-links">
                    <li><a href="{{ route('landing') }}"><i class="fas fa-home"></i> Tentang Kami</a></li>
                    <li><a href="#produk"><i class="fas fa-shopping-bag"></i> Produk</a></li>
                    <li><a href="#kontak"><i class="fas fa-phone"></i> Kontak</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: #333; font-weight: 600; cursor: pointer; font-size: inherit; font-family: inherit;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.5rem 1.5rem; border-radius: 50px;"><i class="fas fa-sign-in-alt"></i> Login Admin</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    @if(isset($product))
        <!-- Product Detail View -->
        @php
            $allImages = collect([
                ['path' => $product->main_image, 'type' => 'main']
            ])->concat(
                $product->galleries->map(fn($g) => ['path' => $g->image_path, 'type' => 'gallery'])
            );
        @endphp

        <div class="container">
            <div class="product-detail-container">
                <div class="product-detail-grid">
                    <div class="product-image-section">
                        @if($allImages->count() > 1)
                            <!-- Multiple Images - CSS Gallery -->
                            <div class="image-gallery-container">
                                <div class="gallery-counter">
                                    <i class="fas fa-images"></i>
                                    {{ $allImages->count() }} Foto
                                </div>

                                <div class="gallery-slides" id="gallery">
                                    @foreach($allImages as $index => $image)
                                        <div class="gallery-slide" id="slide-{{ $index }}">
                                            <img src="{{ Storage::url($image['path']) }}" alt="{{ $product->name }}">
                                        </div>
                                    @endforeach
                                </div>

                                <div class="gallery-thumbnails">
                                    @foreach($allImages as $index => $image)
                                        <a href="#slide-{{ $index }}">
                                            <img src="{{ Storage::url($image['path']) }}" 
                                                 alt="Thumbnail {{ $index + 1 }}" 
                                                 class="gallery-thumbnail">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <!-- Single Image -->
                            <img src="{{ Storage::url($product->main_image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="single-image">
                        @endif
                    </div>
                    
                    <div class="product-info-section">
                        <div class="product-badges">
                            <span class="badge badge-brand">{{ $product->brand->name }}</span>
                            <span class="badge badge-category">{{ $product->category->name }}</span>
                        </div>
                        
                        <h1 class="product-title">{{ $product->name }}</h1>
                        
                        <div class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        
                        <h2 class="product-description-title">Deskripsi Produk</h2>
                        <div class="product-description">
                            {{ $product->description }}
                        </div>

                        <a href="https://wa.me/6282386810527?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}" 
                           target="_blank" 
                           class="whatsapp-btn">
                            <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                        </a>
                        
                        <a href="{{ route('landing') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i> Kembali ke Semua Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Product List View -->
        <div class="hero">
            <h1><i class="fas fa-glasses"></i> Kacamata Premium Berkualitas</h1>
            <p>Temukan kacamata berkualitas tinggi dengan desain terkini</p>
        </div>

        <!-- About Section -->
        <div class="container">
            <div class="info-section">
                <h2><i class="fas fa-store"></i> Tentang Kami</h2>
                <div class="about-content">
                    <p>Selamat datang di <strong>Kacamata Aziz</strong>, destinasi terpercaya Anda untuk kacamata berkualitas tinggi. 
                    Kami berkomitmen untuk menyediakan produk-produk terbaik dengan harga terjangkau, melayani pelanggan dengan sepenuh hati, 
                    dan memastikan setiap pembelian Anda adalah investasi untuk penampilan dan kesehatan mata yang lebih baik.</p>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Pelanggan Puas</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-box"></i></div>
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Produk Tersedia</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-award"></i></div>
                        <div class="stat-number">5</div>
                        <div class="stat-label">Tahun Pengalaman</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-star"></i></div>
                        <div class="stat-number">4.9</div>
                        <div class="stat-label">Rating Pelanggan</div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="info-section">
                <h2><i class="fas fa-gem"></i> Mengapa Memilih Kami?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                        <div class="feature-title">Produk Original</div>
                        <div class="feature-desc">100% produk original dari brand ternama dengan garansi resmi</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-tags"></i></div>
                        <div class="feature-title">Harga Terbaik</div>
                        <div class="feature-desc">Harga kompetitif dengan kualitas premium yang terjamin</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="feature-title">Pengiriman Cepat</div>
                        <div class="feature-desc">Pengiriman ke seluruh Indonesia dengan packaging aman</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <div class="feature-title">Layanan 24/7</div>
                        <div class="feature-desc">Customer service siap membantu Anda kapan saja</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="feature-title">Garansi Resmi</div>
                        <div class="feature-desc">Semua produk dilengkapi dengan garansi resmi dari brand</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-exchange-alt"></i></div>
                        <div class="feature-title">Tukar Tambah</div>
                        <div class="feature-desc">Program tukar tambah untuk kacamata lama Anda</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container" id="produk">
    <div class="info-section">
        <h2><i class="fas fa-shopping-bag"></i> Produk Kami</h2>
    </div>

    <!-- Search & Filter Section -->
    <div class="product-filter-section">
        <form action="{{ url('/#produk') }}" method="GET" class="product-filter-form">
            <div class="filter-row">
                <!-- Search Input -->
                <div class="filter-item filter-search">
                    <div class="filter-input-wrapper">
                        <i class="fas fa-search filter-icon"></i>
                        <input 
                            type="text" 
                            name="search" 
                            class="filter-input" 
                            placeholder="Cari produk..." 
                            value="{{ $search ?? '' }}"
                        >
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div class="filter-item">
                    <select name="category" class="filter-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Brand Filter -->
                <div class="filter-item">
                    <select name="brand" class="filter-select">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $br)
                            <option value="{{ $br->id }}" {{ $brand == $br->id ? 'selected' : '' }}>
                                {{ $br->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Sort Filter -->
                <div class="filter-item">
                    <select name="sort" class="filter-select">
                        <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                    </select>
                </div>
                
                <!-- Buttons -->
                <div class="filter-item filter-buttons">
                    <button type="submit" class="btn-filter btn-filter-apply">
                        <i class="fas fa-filter"></i> Terapkan
                    </button>
                    
                    @if($search || $category || $brand || ($sort && $sort != 'latest'))
                        <a href="{{ url('/#produk') }}" class="btn-filter btn-filter-reset">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Active Filter Info -->
        @if($search || $category || $brand)
            <div class="active-filters">
                <i class="fas fa-info-circle"></i>
                <span>Filter Aktif:</span>
                
                @if($search)
                    <span class="filter-tag">
                        <i class="fas fa-search"></i> "{{ $search }}"
                    </span>
                @endif
                
                @if($category)
                    @php
                        $selectedCategory = $categories->firstWhere('id', $category);
                    @endphp
                    @if($selectedCategory)
                        <span class="filter-tag">
                            <i class="fas fa-list"></i> {{ $selectedCategory->name }}
                        </span>
                    @endif
                @endif
                
                @if($brand)
                    @php
                        $selectedBrand = $brands->firstWhere('id', $brand);
                    @endphp
                    @if($selectedBrand)
                        <span class="filter-tag">
                            <i class="fas fa-tag"></i> {{ $selectedBrand->name }}
                        </span>
                    @endif
                @endif
                
                <span class="filter-result-count">
                    {{ $products->total() }} produk ditemukan
                </span>
            </div>
        @endif
    </div>

    @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
                @php
                    $allProductImages = collect([
                        ['path' => $product->main_image]
                    ])->concat(
                        $product->galleries->map(fn($g) => ['path' => $g->image_path])
                    );
                @endphp

                <div class="product-card">
                    @if($allProductImages->count() > 1)
                        <!-- Multiple Images - CSS Gallery -->
                        <div class="product-gallery-container">
                            <div class="product-gallery-counter">
                                <i class="fas fa-images"></i>
                                {{ $allProductImages->count() }} Foto
                            </div>

                            <div class="product-gallery-slides" id="gallery-{{ $product->id }}">
                                @foreach($allProductImages as $index => $image)
                                    <div class="product-gallery-slide" id="product-{{ $product->id }}-slide-{{ $index }}">
                                        <img src="{{ Storage::url($image['path']) }}" alt="{{ $product->name }}">
                                    </div>
                                @endforeach
                            </div>

                            <div class="product-gallery-thumbnails">
                                @foreach($allProductImages as $index => $image)
                                    <a href="#product-{{ $product->id }}-slide-{{ $index }}">
                                        <img src="{{ Storage::url($image['path']) }}" 
                                             alt="Thumbnail {{ $index + 1 }}" 
                                             class="product-gallery-thumbnail">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Single Image -->
                        <div class="product-single-image">
                            <img src="{{ Storage::url($product->main_image) }}" 
                                 alt="{{ $product->name }}">
                        </div>
                    @endif
                    
                    <div class="product-content">
                        <div class="product-meta">
                            <span class="product-brand">{{ $product->brand->name }}</span>
                            <span class="product-category">{{ $product->category->name }}</span>
                        </div>
                        
                        <div class="product-card-link">
                            <div class="product-name">
                                {{ $product->name }}
                            </div>
                        </div>

                        
                        <div class="product-price-card">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <div class="product-actions">
                            <a href="https://wa.me/6285263029024?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%3A%0A%0A{{ urlencode($product->name) }}%0AHarga%3A%20Rp%20{{ urlencode(number_format($product->price, 0, ',', '.')) }}%0A%0A{{ urlencode(asset('storage/' . $product->main_image)) }}" 
                            target="_blank" 
                            class="btn btn-whatsapp">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="{{ route('product.detail', $product->id) }}" class="btn btn-detail">
                                <i class="fas fa-info-circle"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            @if($search || $category || $brand)
                <h3>Produk Tidak Ditemukan</h3>
                <p>Tidak ada produk yang sesuai dengan filter yang dipilih</p>
                <a href="{{ url('/#produk') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Lihat Semua Produk
                </a>
            @else
                <h3>Belum Ada Produk</h3>
                <p>Belum ada produk yang tersedia saat ini</p>
            @endif
        </div>
    @endif
</div>

        <!-- Contact Section -->
        <div class="container" id="kontak">
            <div class="info-section">
                <h2><i class="fas fa-phone-alt"></i> Hubungi Kami</h2>
                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                        <div class="contact-title">WhatsApp</div>
                        <div class="contact-detail">
                            <a href="https://wa.me/6285263029024" target="_blank">+62 852-6302-9024</a>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-title">Email</div>
                        <div class="contact-detail">
                            <a href="mailto:info@kacamata.com">azizkacamata@mail.com</a>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-title">Alamat</div>
                        <div class="contact-detail">
                            Bukittinggi, Sumatera Barat
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Kacamata Aziz. All rights reserved.</p>
        <p style="margin-top: 0.5rem;">Menyediakan kacamata berkualitas untuk penampilan terbaik Anda</p>
    </footer>
</body>
</html>