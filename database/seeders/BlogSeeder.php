<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use App\Models\Faq;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Blog Yazıları
        $posts = [
            [
                'title' => 'Web Siteniz İçin SEO Neden Önemlidir?',
                'slug' => 'web-siteniz-icin-seo-neden-onemlidir',
                'excerpt' => 'SEO (Arama Motoru Optimizasyonu), web sitenizin Google ve diğer arama motorlarında üst sıralarda yer alması için yapılan çalışmaların tamamıdır.',
                'content' => '<h2>SEO Nedir?</h2><p>SEO (Search Engine Optimization), arama motoru optimizasyonu anlamına gelir. Web sitenizin arama motorlarında üst sıralarda yer almasını sağlayan tekniklerin bütünüdür.</p>

<h3>SEO\'nun Faydaları</h3>
<ul>
<li><strong>Organik Trafik Artışı:</strong> Arama motorlarından gelen ziyaretçi sayısı artar</li>
<li><strong>Maliyet Etkinlik:</strong> Reklamlara göre daha düşük maliyetlidir</li>
<li><strong>Marka Bilinirliği:</strong> Markanız daha fazla tanınır</li>
<li><strong>Güvenilirlik:</strong> Üst sıralardaki siteler daha güvenilir görülür</li>
</ul>

<h3>Temel SEO Teknikleri</h3>
<p>1. <strong>Anahtar Kelime Araştırması:</strong> Hedef kitlenizin aradığı kelimeleri bulun</p>
<p>2. <strong>İçerik Kalitesi:</strong> Özgün ve değerli içerikler üretin</p>
<p>3. <strong>Teknik SEO:</strong> Site hızını optimize edin</p>
<p>4. <strong>Backlink Oluşturma:</strong> Kaliteli sitelerden bağlantı alın</p>

<h3>Sonuç</h3>
<p>SEO, web sitenizin başarısı için kritik öneme sahiptir. Doğru SEO stratejisi ile rakiplerinizin önüne geçebilir ve daha fazla müşteriye ulaşabilirsiniz.</p>',
                'meta_title' => 'SEO Neden Önemlidir? | Web Sitesi Optimizasyonu',
                'meta_description' => 'SEO\'nun web siteniz için önemi ve faydaları. Arama motorlarında üst sıralara çıkmanın yolları.',
                'meta_keywords' => 'seo, arama motoru optimizasyonu, web sitesi seo, google seo',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(5),
                'views' => 245,
                'reading_time' => 5
            ],
            [
                'title' => 'E-Ticaret Siteniz İçin 10 Temel Özellik',
                'slug' => 'e-ticaret-siteniz-icin-10-temel-ozellik',
                'excerpt' => 'Başarılı bir e-ticaret sitesi oluşturmak için mutlaka olması gereken 10 temel özelliği keşfedin.',
                'content' => '<h2>E-Ticaret Sitenizde Olması Gerekenler</h2>
<p>E-ticaret siteleri, online satış yapmanın en etkili yoludur. Ancak başarılı olmak için belirli özelliklere sahip olmalıdır.</p>

<h3>1. Kolay Kullanımlı Arayüz</h3>
<p>Kullanıcılarınız siteyi kolayca gezinebilmeli ve aradıklarını hızlıca bulabilmelidir.</p>

<h3>2. Güvenli Ödeme Sistemi</h3>
<p>SSL sertifikası ve güvenli ödeme altyapısı mutlaka olmalıdır.</p>

<h3>3. Mobil Uyumluluk</h3>
<p>Alışverişlerin %70\'i mobil cihazlardan yapılıyor. Responsive tasarım şart!</p>

<h3>4. Hızlı Yükleme</h3>
<p>Site hızı, dönüşüm oranını doğrudan etkiler. 3 saniyeden uzun yüklenme müşteri kaybettirir.</p>

<h3>5. Ürün Filtreleme ve Arama</h3>
<p>Kullanıcılar istedikleri ürünü kolayca filtreleyip bulabilmelidir.</p>

<h3>6. Müşteri Yorumları</h3>
<p>Gerçek müşteri yorumları güven oluşturur ve dönüşümü artırır.</p>

<h3>7. Canlı Destek</h3>
<p>Anlık destek, müşteri memnuniyetini artırır.</p>

<h3>8. Sepet ve Favori Listeleri</h3>
<p>Kullanıcılar alışverişe devam edebilmeli ve favorilerine ekleyebilmelidir.</p>

<h3>9. Kolay İade ve İptal</h3>
<p>Net iade politikası müşteriİ güvenini artırır.</p>

<h3>10. Analiz ve Raporlama</h3>
<p>Satış verilerinizi takip edebilmek için detaylı raporlama sistemi gereklidir.</p>',
                'meta_title' => 'E-Ticaret Siteniz İçin 10 Temel Özellik | Boz Tech',
                'meta_description' => 'Başarılı e-ticaret siteleri için olmazsa olmaz 10 özellik. Online mağazanızı bu özelliklerle güçlendirin.',
                'meta_keywords' => 'e-ticaret, online satış, e-ticaret özellikleri, e-ticaret sitesi',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(10),
                'views' => 312,
                'reading_time' => 7
            ],
            [
                'title' => 'Web Sitenizin Hızını Nasıl Artırırsınız?',
                'slug' => 'web-sitenizin-hizini-nasil-artirirsiniz',
                'excerpt' => 'Site hızı, kullanıcı deneyimi ve SEO için kritik öneme sahiptir. Web sitenizi hızlandırmanın pratik yollarını öğrenin.',
                'content' => '<h2>Site Hızı Neden Önemlidir?</h2>
<p>Web sitenizin hızı, hem kullanıcı deneyimini hem de SEO performansınızı doğrudan etkiler.</p>

<h3>Hızlandırma Teknikleri</h3>
<ol>
<li><strong>Resim Optimizasyonu:</strong> Resimleri sıkıştırın ve WebP formatı kullanın</li>
<li><strong>Cache Kullanımı:</strong> Browser ve server cache\'i etkinleştirin</li>
<li><strong>CDN Kullanımı:</strong> İçeriklerinizi global olarak dağıtın</li>
<li><strong>Kod Sıkıştırma:</strong> CSS ve JavaScript dosyalarını minify edin</li>
<li><strong>HTTP/2 Kullanımı:</strong> Modern protokolleri kullanın</li>
</ol>

<h3>Performans Testi</h3>
<p>Google PageSpeed Insights ile sitenizin hızını ölçebilirsiniz.</p>

<h3>Sonuç</h3>
<p>Hızlı bir web sitesi, daha fazla ziyaretçi ve daha yüksek dönüşüm oranı anlamına gelir.</p>',
                'meta_title' => 'Web Site Hızlandırma Teknikleri | Performance Optimization',
                'meta_description' => 'Web sitenizin yükleme hızını artırmanın en etkili yolları. Site performansını optimize edin.',
                'meta_keywords' => 'site hızı, web performansı, sayfa hızı, site optimizasyonu',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(15),
                'views' => 189,
                'reading_time' => 6
            ]
        ];

        foreach ($posts as $postData) {
            BlogPost::create($postData);
        }

        // SSS'ler
        $faqs = [
            // Genel Sorular
            [
                'question' => 'Hazır web sitesi nedir?',
                'answer' => 'Hazır web sitesi, önceden tasarlanmış ve kodlanmış, anında kullanıma hazır web sitesi şablonlarıdır. Bu şablonlar, içerik değiştirilerek kişiselleştirilebilir ve kısa sürede yayına alınabilir.',
                'category' => 'genel',
                'sort_order' => 1
            ],
            [
                'question' => 'Hazır site mi yoksa özel tasarım mı tercih etmeliyim?',
                'answer' => 'Hazır siteler hızlı ve ekonomik çözümdür. Eğer standart bir ihtiyacınız varsa ve hızlı başlamak istiyorsanız hazır site idealdir. Özel tasarım ise tamamen size özel, benzersiz bir site istiyorsanız ve bütçeniz daha yüksekse tercih edilmelidir.',
                'category' => 'genel',
                'sort_order' => 2
            ],
            [
                'question' => 'Teslim süresi ne kadardır?',
                'answer' => 'Hazır web siteleri için teslim süresi ortalama 1-3 gündür. İçerik hazırlama ve özelleştirmeler dahil edildiğinde bu süre 5-7 güne kadar çıkabilir. Özel tasarım projeler ise 2-4 hafta arasında değişmektedir.',
                'category' => 'genel',
                'sort_order' => 3
            ],
            
            // Teknik Sorular
            [
                'question' => 'Web sitemi kendim güncelleyebilir miyim?',
                'answer' => 'Evet, tüm hazır sitelerimiz kullanıcı dostu admin paneli ile birlikte gelir. Teknik bilgi gerektirmeden içerik, resim ve diğer bilgileri güncelleyebilirsiniz. Ayrıca eğitim videoları ve dokümantasyon da sağlıyoruz.',
                'category' => 'teknik',
                'sort_order' => 1
            ],
            [
                'question' => 'Mobil uyumlu mu?',
                'answer' => 'Evet, tüm web sitelerimiz responsive tasarıma sahiptir. Yani mobil telefon, tablet ve bilgisayarda mükemmel görüntülenir. Mobil uyumluluk, Google SEO için de kritik öneme sahiptir.',
                'category' => 'teknik',
                'sort_order' => 2
            ],
            [
                'question' => 'Hosting ve domain dahil mi?',
                'answer' => 'Domain ve hosting hizmetleri paket fiyatına dahil değildir. Ancak size uygun hosting paketleri önerebilir ve kurulum hizmetini ücretsiz yapabiliriz. İsterseniz mevcut hosting hesabınıza kurulum yapılabilir.',
                'category' => 'teknik',
                'sort_order' => 3
            ],
            
            // Fiyatlandırma
            [
                'question' => 'Ödeme nasıl yapılır?',
                'answer' => 'Kredi kartı, banka havalesi veya EFT ile ödeme yapabilirsiniz. Ayrıca bazı projelerde taksitli ödeme seçeneği de sunuyoruz. Fiyat teklifiniz onaylandıktan sonra %50 kapora, teslimde kalan %50 ödenir.',
                'category' => 'fiyatlandirma',
                'sort_order' => 1
            ],
            [
                'question' => 'Fiyatlara KDV dahil mi?',
                'answer' => 'Web sitemizde gösterilen tüm fiyatlar KDV dahildir. Faturanızda görünen tutar, sipariş özeti ekranındaki tutarla aynı olacaktır.',
                'category' => 'fiyatlandirma',
                'sort_order' => 2
            ],
            [
                'question' => 'İptal ve iade politikanız nedir?',
                'answer' => 'Proje başlamadan önce ön ödemeniz %100 iade edilir. Proje başladıktan sonra, ilk tasarım onayına kadar %50 iade yapılır. Tasarım onayından sonra iade yapılmamaktadır. Detaylı bilgi için sözleşmemizi inceleyebilirsiniz.',
                'category' => 'fiyatlandirma',
                'sort_order' => 3
            ],
            
            // Destek
            [
                'question' => 'Teknik destek sağlıyor musunuz?',
                'answer' => 'Evet, teslimden sonra 30 gün ücretsiz teknik destek sağlıyoruz. Bu süre içinde karşılaştığınız sorunları çözüyoruz ve sorularınızı yanıtlıyoruz. Sonrasında aylık veya yıllık destek paketleri sunuyoruz.',
                'category' => 'destek',
                'sort_order' => 1
            ],
            [
                'question' => 'SEO hizmeti veriyor musunuz?',
                'answer' => 'Evet, temel SEO optimizasyonu tüm sitelerimizde mevcuttur. İleri seviye SEO, içerik yazımı ve Google Ads yönetimi için ayrı paketlerimiz bulunmaktadır.',
                'category' => 'destek',
                'sort_order' => 2
            ]
        ];

        foreach ($faqs as $faqData) {
            Faq::create($faqData);
        }
    }
}
