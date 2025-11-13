<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Toko Kacamata</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/lgkacamata.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('assets/css/layoutadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datamaster.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/profile.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                <img src="{{ asset('assets/img/lgkacamata.png') }}" alt="Logo Toko Kacamata" style="height:70px; width:auto;">
                    </div>
                    <h2>Kacamata Aziz</h2>
                </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('brands.index') }}" class="{{ request()->routeIs('brands.*') ? 'active' : '' }}">
                        <i class="fas fa-tag"></i>
                        <span>Merek</span>
                    </a>
                </li>
                
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Navbar -->
            <nav class="navbar">
                <div class="navbar-left">
                    <button id="sidebarToggle" class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>
                <div class="navbar-right">

                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-trigger" onclick="toggleDropdown()">
                            <div class="profile-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="profile-info">
                                <div class="profile-name">{{ Auth::user()->name }}</div>
                                <div class="profile-role">Administrator</div>
                            </div>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </div>

                        <div class="dropdown-menu">
                            <div class="dropdown-header">
                                <div class="dropdown-header-name">{{ Auth::user()->name }}</div>
                                <div class="dropdown-header-email">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="dropdown-items">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="fas fa-user"></i>
                                    <span>Lihat Profil</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left;">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="content-area">
                {{-- Notifikasi Sukses --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Berhasil!</strong>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Notifikasi Error --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            <strong>Gagal!</strong>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan:
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

                @yield('content')
            </div>

            {{-- UNIVERSAL MODAL KONFIRMASI --}}
            <div id="universalModal" class="modal-overlay">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 id="modalTitle">Konfirmasi</h2>
                    </div>
                    <div class="modal-body">
                        <p id="modalMessage">Apakah Anda yakin?</p>
                        <div id="modalWarning" style="display: none; background: #fff3cd; padding: 12px; border-radius: 8px; margin-top: 12px; border-left: 4px solid #ffc107;">
                            <strong style="color: #856404;">⚠️ Peringatan:</strong>
                            <p id="modalWarningText" style="color: #856404; margin: 5px 0 0 0;"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="modalCancelBtn" class="modal-btn modal-btn-cancel">Batal</button>
                        <button id="modalConfirmBtn" class="modal-btn modal-btn-confirm">Konfirmasi</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/template.js') }}"></script>

    @stack('scripts')
</body>
</html>