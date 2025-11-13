<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kacamata Aziz</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/lgkacamata.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="split-container">
    <!-- Panel Kiri -->
    <div class="info-panel">
        <div class="info-content">
            <div class="info-logo">
                <img src="{{ asset('assets/img/lgkacamata.png') }}" alt="Logo Toko Kacamata" style="height:170px; width:auto;">
            </div>
            <h2>Kacamata Aziz</h2>
        </div>
    </div>

    <!-- Panel Kanan -->
    <div class="form-panel">
        <div class="login-container">
            <div class="login-card">
                <div class="login-content">
                    <div class="logo-section">
                        <div class="logo-icon">
                            <i class="fas fa-glasses"></i>
                        </div>
                        <h1 class="login-title">Admin Login</h1>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="form-input @error('email') error @enderror"
                                placeholder="xxxxxx@gmail.com"
                            >
                            @error('email')
                                <p class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="form-input @error('password') error @enderror"
                                placeholder="••••••••"
                            >
                            @error('password')
                                <p class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="form-footer">

                            @if (Route::has('password.request'))
                                <a class="forgot-link" href="{{ route('password.request') }}">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="submit-btn">
                            <i class="fas fa-sign-in-alt"></i> LOGIN
                        </button>
                    </form>

                    <div class="divider"><span>atau</span></div>

                    <div class="back-link-wrapper">
                        <a href="{{ route('landing') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
                        </a>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
