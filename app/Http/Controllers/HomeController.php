<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Ana sayfa görünümünü döndürür
     */
    public function index()
    {
        // Portföy projeleri (örnek veriler - gerçek projelerle değiştirilecek)
        $portfolio = [
            [
                'title' => 'E-Ticaret Platformu',
                'description' => 'Modern ve kullanıcı dostu e-ticaret çözümü',
                'image' => 'https://via.placeholder.com/400x300/4F46E5/FFFFFF?text=E-Ticaret',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL'],
                'category' => 'Web Development'
            ],
            [
                'title' => 'Kurumsal Web Sitesi',
                'description' => 'Responsive ve SEO uyumlu kurumsal web sitesi',
                'image' => 'https://via.placeholder.com/400x300/059669/FFFFFF?text=Kurumsal+Site',
                'technologies' => ['Laravel', 'Tailwind CSS', 'MySQL'],
                'category' => 'Web Development'
            ],
            [
                'title' => 'Mobil Uygulama',
                'description' => 'iOS ve Android için native mobil uygulama',
                'image' => 'https://via.placeholder.com/400x300/DC2626/FFFFFF?text=Mobil+App',
                'technologies' => ['React Native', 'Node.js', 'MongoDB'],
                'category' => 'Mobile Development'
            ],
            [
                'title' => 'API Geliştirme',
                'description' => 'RESTful API ve mikroservis mimarisi',
                'image' => 'https://via.placeholder.com/400x300/7C3AED/FFFFFF?text=API+Development',
                'technologies' => ['Laravel', 'Docker', 'Redis'],
                'category' => 'Backend Development'
            ]
        ];

        // Hizmetler
        $services = [
            [
                'icon' => '💻',
                'title' => 'Web Geliştirme',
                'description' => 'Modern, responsive ve SEO uyumlu web siteleri geliştiriyoruz.'
            ],
            [
                'icon' => '📱',
                'title' => 'Mobil Uygulama',
                'description' => 'iOS ve Android platformları için native ve cross-platform uygulamalar.'
            ],
            [
                'icon' => '🔧',
                'title' => 'Yazılım Çözümleri',
                'description' => 'İşletmenize özel yazılım çözümleri ve sistem entegrasyonları.'
            ],
            [
                'icon' => '☁️',
                'title' => 'Bulut Hizmetleri',
                'description' => 'AWS, Azure ve Google Cloud platformlarında bulut çözümleri.'
            ]
        ];

        return view('home', compact('portfolio', 'services'));
    }
}