<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Landing Page Routes (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/product/{id}', [LandingPageController::class, 'show'])->name('product.detail');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
// Guest Only (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Authenticated Only (Sudah Login)
Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $totalProducts = \App\Models\Product::count();
        $totalCategories = \App\Models\Category::count();
        $totalBrands = \App\Models\Brand::count();
        $recentProducts = \App\Models\Product::with(['category', 'brand'])
                            ->latest()
                            ->take(10)
                            ->get();
        
        return view('dashboard', compact(
            'totalProducts', 
            'totalCategories', 
            'totalBrands', 
            'recentProducts'
        ));
    })->name('dashboard');
    
    // CRUD Kategori
    Route::resource('categories', CategoryController::class);
    
    // CRUD Merek
    Route::resource('brands', BrandController::class);
    
    // CRUD Produk
    Route::resource('products', ProductController::class);
    // Tambahkan route untuk hapus gallery image
    Route::delete('products/gallery/{id}', [ProductController::class, 'deleteGalleryImage'])
        ->name('products.gallery.delete');
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});