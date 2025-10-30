<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Blog ana sayfası
     */
    public function index()
    {
        $posts = BlogPost::published()
            ->latest()
            ->paginate(9);

        $featuredPost = BlogPost::published()
            ->latest()
            ->first();

        return view('blog.index', compact('posts', 'featuredPost'));
    }

    /**
     * Blog yazısı detay
     */
    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Görüntülenme sayısını artır
        $post->incrementViews();

        // İlgili yazılar
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    /**
     * SSS sayfası
     */
    public function faq()
    {
        $faqs = Faq::active()->ordered()->get();
        
        // Kategorilere göre grupla
        $faqsByCategory = $faqs->groupBy('category');

        return view('blog.faq', compact('faqsByCategory'));
    }
}