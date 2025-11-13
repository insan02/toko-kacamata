<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $brand = $request->input('brand');
        $sort = $request->input('sort', 'latest'); // default: latest
        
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
            ->when($sort, function($query, $sort) {
                switch($sort) {
                    case 'price_asc':
                        return $query->orderBy('price', 'asc');
                    case 'price_desc':
                        return $query->orderBy('price', 'desc');
                    case 'name_asc':
                        return $query->orderBy('name', 'asc');
                    case 'name_desc':
                        return $query->orderBy('name', 'desc');
                    default: // latest
                        return $query->latest();
                }
            })
            ->paginate(12)
            ->withQueryString();
        
        // Ambil data untuk filter
        $categories = \App\Models\Category::orderBy('name')->get();
        $brands = \App\Models\Brand::orderBy('name')->get();
        
        return view('landingpage', compact('products', 'search', 'categories', 'brands', 'category', 'brand', 'sort'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand'])
                            ->findOrFail($id);

        // Gunakan view yang sama dengan variabel $product
        return view('landingpage', compact('product'));
    }
}