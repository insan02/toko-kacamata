<?php

namespace App\Http\Controllers;

use App\Models\Brand; // Pastikan Anda sudah memiliki model Brand
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Menampilkan daftar semua merek.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $brands = Brand::withCount('products')
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'asc')
            ->paginate(10)
            ->withQueryString(); // Agar parameter search tetap ada saat paginasi

        return view('brands.index', compact('brands', 'search'));
    }

    /**
     * Menampilkan form untuk membuat merek baru.
     */
    public function create()
    {
        return view('brands.create');
    }

    /**
     * Menyimpan merek baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi untuk 'store' (create)
        $validated = $request->validate([
            'name' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/', // Memperbolehkan huruf dan spasi
                'unique:brands,name' // Pastikan unik di tabel 'brands'
            ],
        ], [
            // Pesan error kustom
            'name.required' => 'Nama merek tidak boleh kosong.',
            'name.string' => 'Nama merek harus berupa teks.',
            'name.max' => 'Nama merek maksimal 50 karakter.',
            'name.regex' => 'Nama merek hanya boleh berisi huruf dan spasi',
            'name.unique' => 'Nama merek ini sudah ada.',
        ]);

        $validated['slug'] = Str::slug($validated['name'], '-');

        Brand::create($validated);

        return Redirect::route('brands.index')->with('success', 'Merek baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit merek.
     */
    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    /**
     * Memperbarui merek di database.
     */
    public function update(Request $request, Brand $brand)
    {
        // Validasi untuk 'update' (edit)
        $validated = $request->validate([
            'name' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/',
                Rule::unique('brands')->ignore($brand->id), // Unik, tapi abaikan ID merek ini sendiri
            ],
        ], [
            // Pesan error kustom
            'name.required' => 'Nama merek tidak boleh kosong.',
            'name.string' => 'Nama merek harus berupa teks.',
            'name.max' => 'Nama merek maksimal 50 karakter.',
            'name.regex' => 'Nama merek hanya boleh berisi huruf dan spasi.',
            'name.unique' => 'Nama merek ini sudah digunakan oleh merek lain.',
        ]);

        $brand->update($validated);

        return Redirect::route('brands.index')->with('success', 'Merek berhasil diperbarui!');
    }

    /**
     * Menghapus merek dari database.
     */
    public function destroy(Brand $brand)
    {
        // Opsional: Cek jika merek masih dipakai produk
        if ($brand->products()->count() > 0) {
             return redirect()->route('brands.index')
                             ->with('error', 'Merek tidak bisa dihapus karena masih digunakan oleh produk.');
        }
        
        $brand->delete();
        return Redirect::route('brands.index')->with('success', 'Merek berhasil dihapus!');
    }
}
