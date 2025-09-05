# Çiçek Dükkanı WordPress Teması - gemini-cli Geliştirme Spesifikasyonu

## 🎯 Proje Genel Bilgileri

### Hedef
Yerel çiçek dükkanı için modern, responsive ve kullanıcı dostu WordPress teması

### Platform
- **Geliştirme Ortamı:** Gemini
- **CMS:** WordPress (PHP/MySQL tabanlı)
- **Hedef Kitle:** Yerel müşteriler, özel günler için çiçek siparişi verenler

## 📋 Teknik Spesifikasyonlar

### Temel Teknolojiler
```
- Frontend: HTML5, CSS3, JavaScript (ES6+) [x]
- Framework: Bootstrap 5 [x]
- PHP: 8.0+ uyumlu [x]
- WordPress: 6.0+ uyumlu [x]
- Responsive: Mobile-first yaklaşım [x] (Bootstrap ile temel destek)
- Browser Support: Chrome, Firefox, Safari, Edge (son 3 versiyon) [ ] (Test edilmedi)
```

### Dosya Yapısı
```
flower-shop-theme/
├── style.css (WordPress tema bilgileri) [x]
├── index.php [x]
├── header.php [ ] (get_header() çağrılıyor, dosya oluşturulmadı)
├── footer.php [ ] (get_footer() çağrılıyor, dosya oluşturulmadı)
├── functions.php [x]
├── single.php [ ] (single-products.php oluşturuldu) 
├── page.php [ ] (page-templates/template-catalog.php oluşturuldu)
├── archive.php [ ]
├── 404.php [ ]
├── assets/
│   ├── css/ [x]
│   ├── js/ [x]
│   ├── images/ [x] (Placeholder)
│   └── fonts/ [ ]
├── inc/
│   ├── customizer.php [ ]
│   └── custom-post-types.php [x]
└── template-parts/
    ├── hero-section.php [x]
    ├── product-grid.php [x]
    └── contact-form.php [ ]
```

## 🎨 Tasarım Gereksinimleri

### Renk Paleti
- **Ana Renk:** Soft Pink (#FFB6C1) veya Sage Green (#9CAF88) [x] (style.css'te tanımlı)
- **İkincil Renk:** Warm White (#FEFEFE) [x]
- **Vurgu Rengi:** Deep Rose (#C85A5A) [x]
- **Metin:** Charcoal Gray (#333333) [x]

### Tipografi
- **Ana Font:** Google Fonts - Poppins (modern, temiz) [x]
- **Başlık Font:** Playfair Display (zarif, çiçekçi teması) [x]
- **Font Boyutları:** 
  - H1: 2.5rem [ ]
  - H2: 2rem  [ ]
  - H3: 1.5rem [ ]
  - Body: 1rem [ ]
  - Small: 0.875rem [ ]

### Logo ve Branding
- Logo alanı: 200x80px (responsive) [ ]
- Favicon desteği [ ]
- Çiçek ikonları ve botanik desenler [ ]

## 📱 Sayfa Yapısı ve Özellikler

### Ana Sayfa (Homepage)
```
1. Hero Section [x]
   - Büyük slider/banner (çiçek görselleri) [ ] (Basit resim, slider yok)
   - CTA button: "Sipariş Ver" / "Kataloğu İncele" [x] ("Koleksiyonu Keşfet" butonu)
   - Slogan/tagline alanı [x]

2. Öne Çıkan Ürünler [x]
   - 6-8 ürün kartı [x]
   - Hover efektleri [ ]
   - "Tümünü Gör" linki [ ]

3. Hizmetler Bölümü [ ]
   - Düğün çiçekleri [ ]
   - Cenaze çelenkleri  [ ]
   - Özel günler (doğum günü, yıldönümü) [ ]
   - Ev/ofis dekorasyonu [ ]

4. Hakkımızda Özet [ ]
   - Kısa açıklama (2-3 paragraf) [ ]
   - "Daha Fazla" linki [ ]

5. Müşteri Yorumları [ ]
   - 3-4 testimonial kartı [ ]
   - Star rating sistemi [ ]

6. İletişim Bilgileri [ ]
   - Adres, telefon, email [ ]
   - Çalışma saatleri [ ]
   - Harita entegrasyonu (Google Maps) [ ]
```

### Ürün Kataloğu Sayfası
- Grid layout (3-4 kolon) [x]
- Kategori filtreleme (Buket, Saksı, Aranjman, vb.) [x]
- Fiyat filtreleme [ ]
- Arama fonksiyonu [x]
- Pagination [x]
- Ürün kartlarında: resim, isim, fiyat, "Detay" butonu [x]

### Tekil Ürün Sayfası
- Büyük ürün görseli (zoom özelliği) [x] (Zoom özelliği yok)
- Ürün bilgileri (açıklama, fiyat, adetli stok durumu) [x]
- Benzer ürünler önerisi [x] (En son 3 ürün)
- Sipariş formu (miktar seçimi, not alanı) [x] (İletişim sayfasına yönlendiren basit form)
- Social media paylaşım butonları [x]

### Hakkımızda Sayfası [ ]
- Dükkan hikayesi [ ]
- Ekip tanıtımı (fotoğraf + bio) [ ]
- Misyon/vizyon [ ]
- Sertifikalar/ödüller [ ]

### İletişim Sayfası [ ]
- İletişim formu (ad, email, telefon, mesaj, konu) [ ]
- Harita (Google Maps embed) [ ]
- Adres ve çalışma saatleri [ ]
- Telefon ve WhatsApp iletişim [ ]
- Email adresi [ ]

### Blog/Haberler [ ]
- Çiçek bakım ipuçları [ ]
- Mevsimlik öneriler [ ]
- Özel gün rehberleri [ ]
- Düğün çiçekleri tavsiyeleri [ ]

## ⚙️ WordPress Özelleştirilmeleri

### Custom Post Types
```php
1. Ürünler (Products) [x]
   - Başlık, açıklama, fiyat [x]
   - Galeri (multiple images) [ ]
   - Kategori (Buket, Saksı, Aranjman) [x]
   - Stok durumu [x]
   - Öne çıkan ürün checkbox [ ]

2. Testimonials [x] (CPT tanımlı, meta alanları ve gösterim yok)
   - Müşteri adı [ ]
   - Yorum metni  [ ]
   - Star rating [ ]
   - Fotoğraf (opsiyonel) [ ]

3. Team Members [x] (CPT tanımlı, meta alanları ve gösterim yok)
   - İsim, pozisyon [ ]
   - Bio, fotoğraf [ ]
   - Social media linkleri [ ]
```

### WordPress Customizer Seçenekleri [ ]
- Logo upload [ ]
- Renk seçenekleri (ana, ikincil, vurgu) [ ]
- İletişim bilgileri [ ]
- Social media linkleri [ ]
- Hero section text/CTA [ ]
- Footer copyright text [ ]
- Google Analytics kodu [ ]

### Widget Areas [ ]
- Footer (3 kolon) [ ]
- Sidebar (blog sayfaları için) [ ]
- Homepage sections (esnek kullanım) [ ]

## 📱 Responsive Tasarım

### Breakpoints
```css
- Mobile: 320px - 767px [x] (Bootstrap varsayılanları)
- Tablet: 768px - 1023px  [x] (Bootstrap varsayılanları)
- Desktop: 1024px+ [x] (Bootstrap varsayılanları)
- Large Desktop: 1400px+ [x] (Bootstrap varsayılanları)
```

### Mobile Optimizasyonlar [ ]
- Touch-friendly butonlar (min 44px) [ ]
- Hamburger menu [ ]
- Swipe destekli slider [ ]
- Click-to-call telefon numaraları [ ]
- WhatsApp hızlı erişim butonu [ ]

## 🔧 Fonksiyonel Özellikler

### Sipariş Sistemi
- Basit sipariş formu (WooCommerce entegrasyonu opsiyonel) [x] (Basit form, iletişim sayfasına yönlendirme)
- Email ile sipariş bildirimi [ ]
- Müşteri onay emaili [ ]
- Admin panel sipariş yönetimi [ ]

### İletişim Özellikleri
- Contact Form 7 entegrasyonu [ ] (Form yapısı hazır, entegrasyon yok)
- WhatsApp click-to-chat [x] (Paylaş butonu)
- Telefon click-to-call [ ]
- Email click-to-mail [ ]
- Google Maps entegrasyonu [ ]

### SEO Optimizasyonu
- Yoast SEO uyumluluğu [ ]
- Schema markup (LocalBusiness) [ ]
- Hızlı yükleme (optimized images) [ ]
- Clean URL structure [x] (WordPress permalinkleri)
- Meta descriptions/titles [ ]

## 🚀 GEMINI Geliştirme Talimatları

### 1. Proje Başlatma

- Proje adı: "flower-shop-theme" [x]
- Template: "Blank WordPress Theme" [x]


### 2. Geliştirme Adımları

**Adım 1: Temel Yapı** [x]
```
1. style.css dosyasına WordPress tema header'ı ekle: [x]
2. functions.php dosyasını oluştur ve temel fonksiyonları ekle [x]
3. Ana template dosyalarını oluştur (index, header, footer) [x] (index oluşturuldu, header/footer çağrılıyor)
```

**Adım 2: Asset Management** [x]
```php
// functions.php içinde
function flower_shop_assets() { [x]
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'); [x]
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@400;700&display=swap'); [x]
    wp_enqueue_style('flower-shop-style', get_stylesheet_uri()); [x]
    
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true); [x]
    wp_enqueue_script('flower-shop-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true); [x]
}
add_action('wp_enqueue_scripts', 'flower_shop_assets'); [x]
```

**Adım 3: Custom Post Types** [x]
```php
// inc/custom-post-types.php dosyası oluştur
function create_flower_products_post_type() { [x]
    register_post_type('products', array(
        'labels' => array(
            'name' => 'Ürünler',
            'singular_name' => 'Ürün'
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true
    ));
}
add_action('init', 'create_flower_products_post_type'); [x]
```

**Adım 4: Responsive CSS** [x]
```css
/* assets/css/style.css */
:root {
    --primary-color: #FFB6C1;
    --secondary-color: #FEFEFE;
    --accent-color: #C85A5A;
    --text-color: #333333;
    --font-primary: 'Poppins', sans-serif;
    --font-heading: 'Playfair Display', serif;
} [x]

/* Mobile-first approach */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
} [x]

/* Responsive grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    padding: 2rem 0;
} [x]
```

**Adım 5: JavaScript Interactions** [x]
```javascript
// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling [x]
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            target.scrollIntoView({ behavior: 'smooth' });
        });
    });
    
    // Mobile menu toggle [ ]
    const mobileMenuBtn = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    }
});
```

### 3. Test ve Optimize Etme

**Performans Testleri:** [ ]
- Google PageSpeed Insights [ ]
- GTmetrix [ ]
- Mobile-Friendly Test [ ]

**Browser Testleri:** [ ]
- Chrome DevTools responsive mode [ ]
- Firefox responsive design mode [ ]
- Gerçek cihazlarda test [ ]

**WordPress Testleri:** [ ]
- Theme Check plugin [ ]
- WordPress Coding Standards [ ]
- Accessibility (WCAG 2.1) [ ]

## 📝 Bolt.new'da Geliştirme İpuçları

### Verimli Workflow
1. **Sık sık save** et ve preview kontrol et [x]
2. **Live preview** özelliğini kullan [ ]
3. **Version control** için düzenli commit'ler yap [ ]
4. **Mobile preview** ile responsive test et [ ]

### Debug ve Troubleshooting
```php
// WordPress debug modunu etkinleştir
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### Plugin Önerileri
- **Contact Form 7** - İletişim formu [ ]
- **Yoast SEO** - SEO optimizasyonu  [ ]
- **Smush** - Görsel optimizasyonu [ ]
- **WP Rocket** - Cache/hızlandırma [ ]

## 🎯 Teslim Kriterleri

### Minimum Viable Product (MVP)
✅ Responsive tasarım (mobile, tablet, desktop)  [x] (Temel Bootstrap desteği)
✅ Ana sayfa ile temel sayfa şablonları  [x] (index.php, single-products.php, page-templates/template-catalog.php)
✅ Ürün listeleme ve detay sayfaları  [x]
✅ İletişim formu ve harita entegrasyonu  [x] (Basit form yapısı, harita yok)
✅ WordPress admin panel entegrasyonu  [x] (CPT'ler, meta kutuları)
✅ SEO dostu yapı  [ ]
✅ Cross-browser uyumluluğu  [ ]

### Bonus Özellikler
- WhatsApp entegrasyonu [x] (Paylaş butonu)
- Google Analytics entegrasyonu [ ]
- Social media paylaşım [x]
- Newsletter signup [ ]
- Çoklu dil desteği (Türkçe/İngilizce) [ ]