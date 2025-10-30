<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Faq;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard için istatistikler
        $stats = [
            'customers' => Customer::count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'blog_posts' => BlogPost::count(),
            'faqs' => Faq::count(),
            'total_views' => BlogPost::sum('views'),
        ];

        // Son eklenen kayıtlar
        $recentCustomers = Customer::latest()->take(5)->get();
        $recentProducts = Product::latest()->take(5)->get();
        $recentPosts = BlogPost::latest()->take(5)->get();

        // En çok okunan blog yazıları
        $popularPosts = BlogPost::orderBy('views', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentCustomers', 'recentProducts', 'recentPosts', 'popularPosts'));
    }
}
