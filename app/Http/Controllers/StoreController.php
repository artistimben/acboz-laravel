<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Mağaza ana sayfası
     */
    public function index()
    {
        $categories = Category::withCount('products')->active()->ordered()->get();
        $featuredProducts = Product::with('category')
            ->active()
            ->featured()
            ->ordered()
            ->limit(6)
            ->get();
        
        $latestProducts = Product::with('category')
            ->active()
            ->ordered()
            ->limit(8)
            ->get();

        return view('store.index', compact('categories', 'featuredProducts', 'latestProducts'));
    }

    /**
     * Kategoriye göre ürünleri listele
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->active()
            ->ordered()
            ->paginate(12);

        return view('store.category', compact('category', 'products'));
    }

    /**
     * Ürün detay sayfası
     */
    public function product($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Görüntülenme sayısını artır
        $product->increment('views');

        // İlgili ürünler
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->limit(4)
            ->get();

        return view('store.product', compact('product', 'relatedProducts'));
    }

    /**
     * Ürün arama
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $categoryId = $request->get('category');
        
        $products = Product::with('category')
            ->active()
            ->when($query, function ($q) use ($query) {
                return $q->where('name', 'like', "%{$query}%")
                       ->orWhere('description', 'like', "%{$query}%");
            })
            ->when($categoryId, function ($q) use ($categoryId) {
                return $q->where('category_id', $categoryId);
            })
            ->ordered()
            ->paginate(12);

        $categories = Category::active()->ordered()->get();

        return view('store.search', compact('products', 'categories', 'query', 'categoryId'));
    }
}