@extends('layouts.template')

@section('title', 'Profil')

@section('content')

<div class="form-container">
    
    {{-- KARTU 1: INFORMASI PROFIL --}}
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-user-edit"></i> Informasi Profil</h2>
            <p>Perbarui informasi nama dan email akun Anda</p>
        </div>
        
        <div class="form-body">
            {{-- TAMBAHKAN ID PADA FORM --}}
            <form action="{{ route('profile.update') }}" 
                    method="POST" 
                    class="confirm-form"
                    data-confirm-title="Konfirmasi Update Profil"
                    data-confirm-message="Apakah Anda yakin ingin memperbarui informasi profil ini?"
                    data-confirm-text="Ya, Perbarui">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-user"></i> Nama
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $user->name ?? Auth::user()->name) }}" 
                           required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $user->email ?? Auth::user()->email) }}" 
                           required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle"></i> harus menggunakan domain @gmail.com
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KARTU 2: UBAH PASSWORD --}}
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-key"></i> Ubah Password</h2>
            <p>Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>
        </div>
        
        <div class="form-body">
            {{-- TAMBAHKAN ID PADA FORM --}}
            <form action="{{ route('profile.password.update') }}" 
                    method="POST" 
                    class="confirm-form"
                    data-confirm-title="Konfirmasi Ubah Password"
                    data-confirm-message="Apakah Anda yakin ingin mengubah password akun ini?"
                    data-confirm-text="Ya, Ubah">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label for="current_password" class="form-label">
                        <i class="fas fa-lock-open"></i> Password Saat Ini
                    </label>
                    <input type="password" 
                           name="current_password" 
                           id="current_password" 
                           class="form-control @error('current_password') is-invalid @enderror" 
                           required>
                    @error('current_password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Password Baru
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle"></i> Minimal 8 karakter, kombinasi huruf dan angka
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock"></i> Konfirmasi Password Baru
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           class="form-control" 
                           required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i> Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection


