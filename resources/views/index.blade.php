<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ESBE COMPUTER - Toko Komputer Terpercaya</title>
  <link rel="stylesheet" href="{{asset('build/assets/css/style.css')}}">
  
</head>
<body>

  <!-- Navbar -->
  <header class="navbar" id="navbar">
    <div class="container">
      <div class="nav-inner">
        <a href="#beranda" class="brand">
          <div class="brand-logo"><img src="{{asset('image/esbe.png')}}" alt=""></div>
          <div class="brand-text">
            <strong>ESBE COMPUTER</strong>
            <span>Toko Komputer Modern</span>
          </div>
        </a>

        <nav class="nav-links" id="navLinks">
          <a href="#beranda">Beranda</a>
          <a href="#kategori">Kategori</a>
          <a href="#produk">Produk</a>
          <a href="#promo">Promo</a>
          <a href="#tentang">Keunggulan</a>
          <a href="#kontak">Kontak</a>
        </nav>

        <div class="nav-actions" id="navActions">
          <div class="search-box">
            <span class="search-icon">⌕</span>
            <input type="text" name="keyword" value="{{request('keyword') }}"  placeholder="Cari laptop, VGA, SSD, RAM...">
          </div>

          <button class="nav-icon" aria-label="Keranjang">
            🛒
            <span class="cart-badge">0</span>
          </button>

          <div class="profile-dropdown" id="profileDropdown">
            <button class="nav-icon" aria-label="Akun" id="profileToggle">
              👤
            </button>
            <div class="dropdown-menu" id="dropdownMenu">
              @auth
                <div class="dropdown-header">
                  <span class="dropdown-avatar">👤</span>
                  <div class="dropdown-user-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>{{ Auth::user()->email }}</span>
                  </div>
                </div>
                <div class="dropdown-divider"></div>
                <a href="{{ route('profile') }}" class="dropdown-item">
                  <span class="dropdown-icon">⚙️</span>
                  Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item dropdown-logout">
                    <span class="dropdown-icon">🚪</span>
                    Logout
                  </button>
                </form>
              @else
                <a href="{{ route('login') }}" class="dropdown-item">
                  <span class="dropdown-icon">🔑</span>
                  Login
                </a>
                <a href="{{ route('register') }}" class="dropdown-item">
                  <span class="dropdown-icon">📝</span>
                  Daftar
                </a>
              @endauth
            </div>
          </div>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero" id="beranda">
    <div class="container">
      <div class="hero-wrap">
        <div class="hero-copy">
          <div class="hero-badge">⚡ Solusi Komputer, Gaming, & Upgrade Premium</div>
          <h1 class="hero-title">
            Bangun Setup Impian Anda dengan <span>Performa Terbaik</span>
          </h1>
          <p class="hero-desc">
            ESBE COMPUTER menghadirkan produk komputer original, komponen berkualitas, dan perlengkapan teknologi modern untuk kebutuhan gaming, kerja profesional, dan upgrade harian Anda.
          </p>

          <div class="hero-actions">
            <a href="#produk" class="btn btn-primary">Belanja Sekarang</a>
            <a href="#promo" class="btn btn-secondary">Lihat Promo</a>
          </div>

          <div class="hero-stats">
            <div class="hero-stat">
              <strong>5+</strong>
              <span>Tahun Pengalaman</span>
            </div>
            <div class="hero-stat">
              <strong>220+</strong>
              <span>Pelanggan Puas</span>
            </div>
            <div class="hero-stat">
              <strong>100%</strong>
              <span>Produk Original</span>
            </div>
          </div>
        </div>

        <div class="hero-visual">
          <div class="setup-card">
            <div class="setup-screen"><img src="{{asset('image/tes2.jpg')}}" alt="" width="500" height="230">
              <div class="setup-glow"> </div>
            </div>
            <div class="setup-bars">
              <div class="setup-mini"><img src="{{asset('image/ryzen.jpg')}}" alt="" height="80" width="200"></div>
              <div class="setup-mini"><img src="{{asset('image/rog.png')}}" alt="" height="80" width="200"></div>
              <div class="setup-mini"><img src="{{asset('image/nvidia.png')}}" alt="" height="80" width="200"></div>
            </div>
          </div>
        </div>
      
      </div>
    </div>
  </section>

  <!-- Kategori -->
  <section class="section" id="kategori">
    <div class="container">
      <div class="section-header">
        <div>
          <div class="section-tag">Kategori Produk</div>
          <h2 class="section-title">Semua Kebutuhan Komputer dalam Satu Tempat</h2>
        </div>
        <p class="section-desc">
          Pilihan kategori lengkap untuk gaming setup, workstation, upgrade komponen, hingga aksesoris penunjang performa harian.
        </p>
      </div>

      <div class="category-grid">
        <div class="category-card">
          <img src="{{asset('image/1.png')}}" alt="">
          <h3>PC Gaming</h3>
          <p>Setup bertenaga untuk performa maksimal</p>
        </div>
        <div class="category-card">
          <img src="{{asset('image/2.jpg')}}" alt="">
          <h3>Laptop</h3>
          <p>Untuk kerja, sekolah, desain, dan gaming</p>
        </div>
        <div class="category-card">
          <img src="{{asset('image/3.png')}}" alt="">
          <h3>Processor</h3>
          <p>Pilihan CPU dengan performa optimal</p>
        </div>
        <div class="category-card">
          <img src="{{asset('image/4.png')}}" alt="">
          <h3>VGA</h3>
          <p>Grafis tajam untuk gaming dan editing</p>
        </div>
        <div class="category-card">
          <img src="{{asset('image/5.png')}}" alt="">
          <h3>RAM & Storage</h3>
          <p>Upgrade kecepatan sistem Anda</p>
        </div>
        <div class="category-card">
          <img src="{{asset('image/6.jpg')}}" alt="">
          <h3>Aksesoris</h3>
          <p>Monitor, casing, PSU, dan lainnya</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk -->
  <section class="section" id="produk">
    <div class="container">
      <div class="section-header">
        <div>
          <div class="section-tag">Produk Unggulan</div>
          <h2 class="section-title">Tampilan Produk Lebih Premium & Profesional</h2>
        </div>
        
      </div>

      <div class="products-toolbar">
        <div class="toolbar-info">Katalog produk komputer pilihan untuk kebutuhan harian hingga performa tinggi.</div>
        <div class="toolbar-chip">🔥 Produk Original • Garansi Resmi • Harga Kompetitif</div>
      </div>

      <div class="product-grid">
        @foreach ($produk as $product)
          <div class="product-card">
            <div class="product-media">
              <div class="product-badges">
                {{-- <span class="badge badge-blue">Baru</span>
                <span class="badge badge-dark">Best Seller</span> --}}
              </div>
              <img src="{{ asset('image/' . $product->gambar) }}" alt="{{ $product->nama }}">
            </div>

            <div class="product-content">
              <span class="product-category">{{ $product->category->kategori }}</span>
              <h3 class="product-name">{{ $product->nama }}</h3>
              <p class="product-spec">{{ $product->deskripsi }}</p>

              <div class="product-meta">
                <div class="product-rating">⭐ 4.9 <span style="color:#94a3b8;font-weight:600;">/ review pelanggan</span></div>
                <div class="product-stock">● Ready Stock</div>
              </div>

              <div class="product-footer">
                <div class="product-price">
                  <strong>Rp {{ number_format($product->harga, 0, ',', '.') }}</strong>
                  <span>Harga terbaik hari ini</span>
                </div>
                <a href="{{route('chekout.show', $product->id)}}" class="btn-order">Beli Sekarang</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Promo -->
  
  <section class="section" id="promo">
    <div class="container">
      <div class="promo-banner">
        <div class="promo-content">
          <div class="promo-text">
            <h3>Promo Spesial untuk Upgrade Setup Komputer Anda</h3>
            <p>
              Dapatkan penawaran terbaik untuk berbagai kebutuhan komputer, mulai dari komponen utama hingga perlengkapan pendukung dengan tampilan promo yang tetap clean dan profesional.
            </p>
            <div class="promo-points">
              <span>⚡ Harga Spesial</span>
              <span>🚚 Pengiriman Cepat</span>
              <span>🛡️ Garansi Resmi</span>
            </div>
          </div>

          <div class="promo-side">
            <div class="promo-box">
              <div class="discount">25%</div>
              <p>Diskon hingga untuk produk pilihan</p>
              <a href="#produk" class="btn btn-primary">Lihat Produk</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Keunggulan -->
  <section class="section" id="tentang">
    <div class="container">
      <div class="section-header">
        <div>
          <div class="section-tag">Kenapa Memilih Kami</div>
          <h2 class="section-title">Toko Komputer Modern yang Lebih Meyakinkan</h2>
        </div>
    
      </div>

      <div class="feature-grid">
        <div class="feature-card">
          <img src="{{asset('image/original.jpg')}}" alt="" width="50">
          <h3>Produk Original</h3>
          <p>Seluruh produk yang dijual merupakan produk original dengan kualitas terjamin dan terpercaya.</p>
        </div>

        <div class="feature-card">
          <img src="{{asset('image/garansiresmi.png')}}" alt="" width="50">
          <h3>Garansi Resmi</h3>
          <p>Membantu pelanggan berbelanja dengan lebih aman melalui dukungan garansi resmi distributor.</p>
        </div>

        <div class="feature-card">
           <img src="{{asset('image/pengiriman.png')}}" alt="" width="50">
          <h3>Pengiriman Cepat</h3>
          <p>Proses order cepat dan siap kirim untuk berbagai kebutuhan komputer di seluruh Indonesia.</p>
        </div>

        <div class="feature-card">
           <img src="{{asset('image/support.png')}}" alt="" width="50">
          <h3>Customer Support</h3>
          <p>Tim support siap membantu pelanggan dalam konsultasi produk, pembelian, hingga after sales.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimoni -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <div>
          <div class="section-tag">Review Pelanggan</div>
          
        </div>
        <p class="section-desc">
        </p>
      </div>

      <div class="testimonial-wrap">
        <div class="testimonial-track" id="testimonialTrack">
          <div class="testimonial-card">
            <div class="quote-mark">“</div>
            <p>
              Pelayanannya cepat, tampilannya profesional, dan produk yang saya beli sesuai ekspektasi. Sangat cocok untuk toko komputer yang ingin terlihat lebih meyakinkan dan modern.
            </p>
            <div class="review-meta">
              <div class="review-user">
                <div class="review-avatar"><img src="{{asset('image/riview1.jpg')}}" alt=""></div>
                <div>
                  <strong>Andi Pratama</strong>
                  <span>Pelanggan Laptop & SSD</span>
                </div>
              </div>
              <div class="review-stars">★★★★★</div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="quote-mark">“</div>
            <p>
              Desainnya terasa premium seperti toko teknologi besar. Produk lebih enak dilihat, harga lebih jelas, dan keseluruhan halaman terasa rapi serta profesional.
            </p>
            <div class="review-meta">
              <div class="review-user">
                <div class="review-avatar"><img src="{{asset('image/riview3.jpg')}}" alt=""></div>
                <div>
                  <strong>Rizky Saputra</strong>
                  <span>Pelanggan VGA & Processor</span>
                </div>
              </div>
              <div class="review-stars">★★★★★</div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="quote-mark">“</div>
            <p>
              Saya suka bagian produk unggulan dan promonya. Secara visual sangat cocok untuk toko komputer Indonesia yang ingin tampil modern, clean, dan terpercaya.
            </p>
            <div class="review-meta">
              <div class="review-user">
                <div class="review-avatar"><img src="{{asset('image/riview2.jpg')}}" alt=""></div>
                <div>
                  <strong>Dewi Lestari</strong>
                  <span>Pelanggan Monitor & Aksesoris</span>
                </div>
              </div>
              <div class="review-stars">★★★★★</div>
            </div>
          </div>
        </div>

        <div class="testimonial-controls">
          <button class="control-btn" id="prevTestimonial">←</button>
          <button class="control-btn" id="nextTestimonial">→</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Kontak -->
  <section class="section" id="kontak">
    <div class="container">
      <div class="section-header">
        <div>
          <div class="section-tag">Kontak Kami</div>
          <h2 class="section-title">Hubungi Toko dengan Tampilan yang Lebih Elegan</h2>
        </div>
        <p class="section-desc">
          Informasi kontak ditampilkan dalam card bersih agar mudah dibaca dan memberi kesan profesional.
        </p>
      </div>

      <div class="contact-grid">
        <div class="contact-card">
          <div class="contact-icon"><img src="{{asset('image/maps.jpg')}}" alt=""></div>
          <h3>Alamat</h3>
          <p>Jl. parakan saat II</p>
        </div>

        <div class="contact-card">
          <div class="contact-icon"><img src="{{asset('image/wa.png')}}" alt=""></div>
          <h3>Telepon / WhatsApp</h3>
          <p>0857-9738-7536</p>
        </div>

        <div class="contact-card">
          <div class="contact-icon"><img src="{{asset('image/jam2.png')}}" alt="" ></div>
          <h3>Jam Operasional</h3>
          <p>Senin - Sabtu: 09.00 - 21.00</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container footer-inner">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="brand">
            <div class="brand-logo">💻</div>
            <div class="brand-text">
              <strong style="color:#fff;">ESBE COMPUTER</strong>
              <span style="color:rgba(255,255,255,0.6);">Your Trusted Tech Store</span>
            </div>
          </div>
          <p class="footer-text">
            Toko komputer modern untuk kebutuhan gaming, kerja profesional, upgrade komponen, dan aksesoris komputer dengan tampilan yang lebih premium dan meyakinkan.
          </p>
        </div>

        <div class="footer-col">
          <h4>Bantuan</h4>
          <div class="footer-links">
            <a href="#">Cara Pemesanan</a>
            <a href="#">Metode Pembayaran</a>
            <a href="#">Pengiriman</a>
            <a href="#">Garansi Produk</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Informasi</h4>
          <div class="footer-links">
            <a href="#beranda">Beranda</a>
            <a href="#produk">Produk</a>
            <a href="#promo">Promo</a>
            <a href="#kontak">Kontak</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Newsletter</h4>
          <div class="newsletter">
            <input type="email" placeholder="Masukkan email Anda">
            <button type="button">Berlangganan</button>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2025 ESBE COMPUTER. All rights reserved.</p>
        <div class="socials">
          <a href="#" aria-label="Instagram">⌾</a>
          <a href="#" aria-label="Facebook">f</a>
          <a href="#" aria-label="TikTok">♪</a>
          <a href="#" aria-label="WhatsApp">✆</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // sticky navbar shadow
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function () {
      if (window.scrollY > 10) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // mobile menu
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const navActions = document.getElementById('navActions');

    menuToggle.addEventListener('click', function () {
      navLinks.classList.toggle('show');
      navActions.classList.toggle('show');
    });

    // testimonial slider
    const track = document.getElementById('testimonialTrack');
    const slides = document.querySelectorAll('.testimonial-card');
    const prevBtn = document.getElementById('prevTestimonial');
    const nextBtn = document.getElementById('nextTestimonial');

    let currentSlide = 0;

    function updateSlider() {
      track.style.transform = `translateX(-${currentSlide * 100}%)`;
    }

    nextBtn.addEventListener('click', function () {
      currentSlide = (currentSlide + 1) % slides.length;
      updateSlider();
    });

    prevBtn.addEventListener('click', function () {
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      updateSlider();
    });

    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      updateSlider();
    }, 5000);

    // profile dropdown toggle
    const profileToggle = document.getElementById('profileToggle');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const profileDropdown = document.getElementById('profileDropdown');

    profileToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      dropdownMenu.classList.toggle('show');
      profileToggle.classList.toggle('active');
    });

    document.addEventListener('click', function (e) {
      if (!profileDropdown.contains(e.target)) {
        dropdownMenu.classList.remove('show');
        profileToggle.classList.remove('active');
      }
    });

    // smooth close menu on click
    
  </script>
</body>
</html>