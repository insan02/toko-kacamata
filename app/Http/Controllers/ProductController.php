<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $brand = $request->input('brand');
        
        $products = Product::with(['category', 'brand', 'galleries'])
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($category, function($query, $category) {
                return $query->where('category_id', $category);
            })
            ->when($brand, function($query, $brand) {
                return $query->where('brand_id', $brand);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
        
        // Ambil data untuk filter dropdown
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        
        return view('products.index', compact('products', 'search', 'categories', 'brands', 'category', 'brand'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9\s\-_.,()\[\]]+$/'
            ],
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:1000',
            'description' => [
                'required',
                'string',
                'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9\s\-_.,()\[\]\n\r]+$/'
            ],
            'main_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'gallery_images' => 'nullable|array|max:3',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.regex' => 'Nama produk harus mengandung huruf, tidak boleh hanya angka.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.regex' => 'Deskripsi harus mengandung huruf, tidak boleh hanya angka.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'brand_id.required' => 'Merek wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'main_image.required' => 'Gambar utama wajib diupload.',
            'main_image.image' => 'File harus berupa gambar.',
            'main_image.mimes' => 'Gambar utama harus berformat JPG, JPEG, atau PNG.',
            'main_image.max' => 'Ukuran gambar utama maksimal 2MB.',
            'gallery_images.max' => 'Maksimal 3 foto galeri yang dapat diupload.',
            'gallery_images.*.image' => 'File galeri harus berupa gambar.',
            'gallery_images.*.mimes' => 'Gambar galeri harus berformat JPG, JPEG, atau PNG.',
            'gallery_images.*.max' => 'Ukuran setiap gambar galeri maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            // Simpan gambar utama
            $mainImagePath = $request->file('main_image')->store('products', 'public');

            // Buat produk
            $product = Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'description' => $request->description,
                'main_image' => $mainImagePath,
            ]);

            // Simpan gambar gallery jika ada
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imagePath = $image->store('products/gallery', 'public');
                    
                    ProductGallery::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Product $product)
    {
        $product->load('galleries');
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9\s\-_.,()\[\]]+$/'
            ],
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:1000',
            'description' => [
                'required',
                'string',
                'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9\s\-_.,()\[\]\n\r]+$/'
            ],
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gallery_images' => 'nullable|array|max:3',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'deleted_galleries' => 'nullable|string',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.regex' => 'Nama produk harus mengandung huruf, tidak boleh hanya angka.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.regex' => 'Deskripsi harus mengandung huruf, tidak boleh hanya angka.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'brand_id.required' => 'Merek wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'main_image.image' => 'File harus berupa gambar.',
            'main_image.mimes' => 'Gambar utama harus berformat JPG, JPEG, atau PNG.',
            'main_image.max' => 'Ukuran gambar utama maksimal 2MB.',
            'gallery_images.max' => 'Maksimal 3 foto galeri yang dapat diupload.',
            'gallery_images.*.image' => 'File galeri harus berupa gambar.',
            'gallery_images.*.mimes' => 'Gambar galeri harus berformat JPG, JPEG, atau PNG.',
            'gallery_images.*.max' => 'Ukuran setiap gambar galeri maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $mainImagePath = $product->main_image;

            // Update gambar utama jika ada
            if ($request->hasFile('main_image')) {
                Storage::disk('public')->delete($product->main_image);
                $mainImagePath = $request->file('main_image')->store('products', 'public');
            }

            // Update produk
            $product->update([
                'name' => $request->name,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'description' => $request->description,
                'main_image' => $mainImagePath,
            ]);

            // Hapus galeri yang ditandai untuk dihapus
            if ($request->filled('deleted_galleries')) {
                $deletedIds = explode(',', $request->deleted_galleries);
                foreach ($deletedIds as $galleryId) {
                    $gallery = ProductGallery::find($galleryId);
                    if ($gallery && $gallery->product_id == $product->id) {
                        Storage::disk('public')->delete($gallery->image_path);
                        $gallery->delete();
                    }
                }
            }

            // Tambah gambar gallery baru jika ada
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imagePath = $image->store('products/gallery', 'public');
                    
                    ProductGallery::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product)
    {
        DB::beginTransaction();
        try {
            // Hapus gambar utama
            Storage::disk('public')->delete($product->main_image);

            // Hapus semua gambar gallery
            foreach ($product->galleries as $gallery) {
                Storage::disk('public')->delete($gallery->image_path);
                $gallery->delete();
            }

            // Hapus produk
            $product->delete();

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}