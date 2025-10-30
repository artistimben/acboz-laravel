<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategoriler
        $categories = [
            [
                'name' => 'Kurumsal Web Siteleri',
                'slug' => 'kurumsal-web-siteleri',
                'description' => 'Profesyonel kurumsal web sitesi şablonları',
                'icon' => '🏢',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'E-Ticaret Siteleri',
                'slug' => 'e-ticaret-siteleri',
                'description' => 'Online satış için e-ticaret platformları',
                'icon' => '🛒',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Blog & Haber Siteleri',
                'slug' => 'blog-haber-siteleri',
                'description' => 'İçerik yönetimi için blog ve haber siteleri',
                'icon' => '📝',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Portfolio Siteleri',
                'slug' => 'portfolio-siteleri',
                'description' => 'Kişisel ve kurumsal portfolio siteleri',
                'icon' => '🎨',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Restoran & Cafe',
                'slug' => 'restoran-cafe',
                'description' => 'Restoran ve cafe işletmeleri için özel siteler',
                'icon' => '🍽️',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Yazılım Çözümleri',
                'slug' => 'yazilim-cozumleri',
                'description' => 'Özel yazılım geliştirme hizmetleri',
                'icon' => '💻',
                'is_active' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Ürünler
        $products = [
            [
                'category_id' => 1,
                'name' => 'Modern Kurumsal Web Sitesi',
                'slug' => 'modern-kurumsal-web-sitesi',
                'description' => 'Profesyonel kurumsal kimlik için modern ve responsive web sitesi şablonu. SEO uyumlu, hızlı yüklenen ve mobil uyumlu tasarım.',
                'short_description' => 'Modern ve profesyonel kurumsal web sitesi şablonu',
                'price' => 2500.00,
                'sale_price' => 1999.00,
                'image' => 'https://via.placeholder.com/400x300/4F46E5/FFFFFF?text=Kurumsal+Site',
                'features' => ['Responsive Tasarım', 'SEO Uyumlu', 'Hızlı Yükleme', 'Mobil Uyumlu', 'Admin Paneli'],
                'demo_url' => 'https://demo.boztech.com/kurumsal',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'category_id' => 2,
                'name' => 'E-Ticaret Platformu',
                'slug' => 'e-ticaret-platformu',
                'description' => 'Tam özellikli e-ticaret platformu. Ürün yönetimi, sepet sistemi, ödeme entegrasyonu ve admin paneli dahil.',
                'short_description' => 'Tam özellikli e-ticaret platformu',
                'price' => 5000.00,
                'sale_price' => null,
                'image' => 'https://via.placeholder.com/400x300/059669/FFFFFF?text=E-Ticaret',
                'features' => ['Ürün Yönetimi', 'Sepet Sistemi', 'Ödeme Entegrasyonu', 'Admin Paneli', 'Raporlama'],
                'demo_url' => 'https://demo.boztech.com/eticaret',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'category_id' => 3,
                'name' => 'Blog & Haber Sitesi',
                'slug' => 'blog-haber-sitesi',
                'description' => 'İçerik yönetimi için gelişmiş blog ve haber sitesi. Kategori yönetimi, yorum sistemi ve sosyal medya entegrasyonu.',
                'short_description' => 'Gelişmiş blog ve haber sitesi',
                'price' => 1500.00,
                'sale_price' => 1200.00,
                'image' => 'https://via.placeholder.com/400x300/DC2626/FFFFFF?text=Blog+Site',
                'features' => ['İçerik Yönetimi', 'Kategori Sistemi', 'Yorum Sistemi', 'SEO Uyumlu', 'Sosyal Medya'],
                'demo_url' => 'https://demo.boztech.com/blog',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'category_id' => 4,
                'name' => 'Portfolio Sitesi',
                'slug' => 'portfolio-sitesi',
                'description' => 'Kişisel veya kurumsal portfolio için özel tasarım. Galeri sistemi, proje gösterimi ve iletişim formu dahil.',
                'short_description' => 'Kişisel ve kurumsal portfolio sitesi',
                'price' => 1200.00,
                'sale_price' => null,
                'image' => 'https://via.placeholder.com/400x300/7C3AED/FFFFFF?text=Portfolio',
                'features' => ['Galeri Sistemi', 'Proje Gösterimi', 'İletişim Formu', 'Responsive', 'Hızlı Yükleme'],
                'demo_url' => 'https://demo.boztech.com/portfolio',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'category_id' => 5,
                'name' => 'Restoran Web Sitesi',
                'slug' => 'restoran-web-sitesi',
                'description' => 'Restoran ve cafe işletmeleri için özel tasarım. Menü sistemi, rezervasyon formu ve online sipariş entegrasyonu.',
                'short_description' => 'Restoran ve cafe için özel web sitesi',
                'price' => 2000.00,
                'sale_price' => 1600.00,
                'image' => 'https://via.placeholder.com/400x300/F59E0B/FFFFFF?text=Restoran',
                'features' => ['Menü Sistemi', 'Rezervasyon Formu', 'Online Sipariş', 'Galeri', 'İletişim'],
                'demo_url' => 'https://demo.boztech.com/restoran',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'category_id' => 6,
                'name' => 'CRM Yazılımı',
                'slug' => 'crm-yazilimi',
                'description' => 'Müşteri ilişkileri yönetimi için özel yazılım. Müşteri takibi, satış yönetimi ve raporlama sistemi.',
                'short_description' => 'Müşteri ilişkileri yönetim yazılımı',
                'price' => 8000.00,
                'sale_price' => null,
                'image' => 'https://via.placeholder.com/400x300/10B981/FFFFFF?text=CRM+Software',
                'features' => ['Müşteri Takibi', 'Satış Yönetimi', 'Raporlama', 'Dashboard', 'API Entegrasyonu'],
                'demo_url' => 'https://demo.boztech.com/crm',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'category_id' => 1,
                'name' => 'Kurumsal Landing Page',
                'slug' => 'kurumsal-landing-page',
                'description' => 'Tek sayfa kurumsal landing page. Yüksek dönüşüm oranı için optimize edilmiş tasarım.',
                'short_description' => 'Yüksek dönüşüm için landing page',
                'price' => 800.00,
                'sale_price' => 600.00,
                'image' => 'https://via.placeholder.com/400x300/3B82F6/FFFFFF?text=Landing+Page',
                'features' => ['Tek Sayfa', 'Yüksek Dönüşüm', 'Hızlı Yükleme', 'SEO Uyumlu', 'Responsive'],
                'demo_url' => 'https://demo.boztech.com/landing',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'category_id' => 2,
                'name' => 'Mobil E-Ticaret App',
                'slug' => 'mobil-e-ticaret-app',
                'description' => 'iOS ve Android için native e-ticaret uygulaması. Push notification, offline çalışma ve güvenli ödeme.',
                'short_description' => 'Mobil e-ticaret uygulaması',
                'price' => 12000.00,
                'sale_price' => 10000.00,
                'image' => 'https://via.placeholder.com/400x300/8B5CF6/FFFFFF?text=Mobile+App',
                'features' => ['iOS & Android', 'Push Notification', 'Offline Çalışma', 'Güvenli Ödeme', 'Admin Panel'],
                'demo_url' => 'https://demo.boztech.com/mobile',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 8
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}