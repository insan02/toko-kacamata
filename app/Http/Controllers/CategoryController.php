<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Redirect;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar semua kategori.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $categories = Category::withCount('products')
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'asc')
            ->paginate(10)
            ->withQueryString();
        
        return view('categories.index', compact('categories', 'search'));
    }

    /**
     * Menampilkan form untuk membuat kategori baru.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi untuk 'store' (create)
        $validated = $request->validate([
            'name' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/', // Memperbolehkan huruf dan spasi
                'unique:categories,name' // Pastikan unik di tabel 'categories'
            ],
        ], [
            // Pesan error kustom
            'name.required' => 'Nama kategori tidak boleh kosong.',
            'name.max' => 'Nama kategori maksimal 50 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf dan spasi.',
            'name.unique' => 'Nama kategori ini sudah ada.',
        ]);

        $validated['slug'] = Str::slug($validated['name'], '-');

        Category::create($validated);

        return Redirect::route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit kategori.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui data kategori di database.
     */
    public function update(Request $request, Category $category)
    {
        // Validasi untuk 'update' (edit)
        $validated = $request->validate([
            'name' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/',
                Rule::unique('categories')->ignore($category->id), // Unik, tapi abaikan ID kategori ini sendiri
            ],
        ], [
            // Pesan error kustom
            'name.required' => 'Nama kategori tidak boleh kosong.',
            'name.max' => 'Nama kategori maksimal 50 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf dan spasi.',
            'name.unique' => 'Nama kategori ini sudah digunakan oleh kategori lain.',
        ]);

        $validated['slug'] = Str::slug($validated['name'], '-');

        $category->update($validated);

        return Redirect::route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus kategori dari database.
     */
    public function destroy(Category $category)
    {
        // Opsional: Cek jika kategori masih dipakai produk
        if ($category->products()->count() > 0) {
             return redirect()->route('categories.index')
                             ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk.');
        }

        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus.');
    }
}