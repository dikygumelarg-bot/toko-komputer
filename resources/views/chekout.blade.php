<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Produk - ESBE COMPUTER</title>
  <link rel="stylesheet" href="{{asset('build/assets/css/chekout.css')}}">
</head>
<body>
  <header class="topbar">
    <div class="container">
      <div class="topbar-inner">
        <div class="brand">
          <div class="brand-logo">💻</div>
          <div class="brand-text">
            <strong>ESBE COMPUTER</strong>
            <span>Checkout Produk Premium</span>
          </div>
        </div>

        <a href="{{route('users.index')}}" class="top-link">← Kembali</a>
      </div>
    </div>
  </header>

  <main class="page">
    <div class="container">
      <div class="page-header">
        <h1>Checkout Produk dengan Tampilan Profesional</h1>
        <p>
          Pastikan data pesanan Anda sudah benar. Atur jumlah produk, isi data penerima, lalu lanjutkan checkout untuk menyelesaikan pemesanan.
        </p>
      </div>

      <form action="{{route('chekout.store')}}" method="POST" id="checkoutForm">
        @csrf
        <input type="hidden" name="product_id" value="{{ $produk->id }}">
        <div class="checkout-grid">
          <div>
            <div class="card">
              <div class="card-header">
                <h2>Detail Produk</h2>
                <p>Ringkasan lengkap produk yang akan dibeli, termasuk harga, kategori, dan spesifikasi singkat.</p>
              </div>

              <div class="card-body">
                <div class="product-box">
                  <div class="product-media">
                    <div class="badges">
                      <span class="badge badge-blue">Baru</span>
                      <span class="badge badge-dark">Best Seller</span>
                    </div>
                    <img src="{{asset('image/' . $produk->gambar)}} " alt="Produk">
                  </div>
                  
                 
                  <div>
                    <span class="product-category">{{$produk->category?->kategori}}</span>
                    <h2 class="product-name">{{$produk->nama}}</h2>
                    <p class="product-spec">
                     {{$produk->deskripsi}}
                       </p>

                    <div class="product-meta">
                      <div class="meta-item">
                        <strong>Rating</strong>
                        <span>⭐ 4.9 / review pelanggan</span>
                      </div>
                      <div class="meta-item">
                        <strong>Status</strong>
                        <span style="color: var(--success); font-weight: 700;">● Ready Stock</span>
                      </div>
                    </div>

                    <div class="price-highlight">
                      <strong id="productPrice">{{ number_format($produk->harga, 0, ',', '.')}}</strong>
                      <span>Harga terbaik untuk produk pilihan Anda</span>
                    </div>

                    <div class="section-space">
                      <label for="qty">Jumlah Produk</label>
                      <div class="qty-box">
                        <button type="button" class="qty-btn" id="minusQty">−</button>
                        <input type="number" id="qty" name="qty" class="qty-input" value="1" min="1">
                        <button type="button" class="qty-btn" id="plusQty">+</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
 
            <div class="card section-space">
              <div class="card-header">
                <h2>Data Penerima</h2>
                <p>Isi informasi penerima agar pesanan dapat diproses dengan benar dan profesional.</p>
              </div>

              <div class="card-body">
                <div class="form-grid">
                  <div class="form-group">
                    <label for="customer_nama">Nama Lengkap</label>
                    <input type="text" id="customer_name" name="customer_nama" placeholder="Masukkan nama lengkap">
                  </div>

                  <div class="form-group">
                    <label for="customer_email">Email</label>
                    <input type="email" id="customer_email" name="customer_email" placeholder="Masukkan email aktif">
                  </div>

                  <div class="form-group">
                    <label for="customer_phone">Nomor HP / WhatsApp</label>
                    <input type="text" id="customer_phone" name="customer_nomor" placeholder="Contoh: 081234567890">
                  </div>

                  <div class="form-group full">
                    <label for="customer_address">Alamat Lengkap</label>
                    <textarea id="customer_address" name="customer_alamat" placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                  </div>

                  
                </div>
              </div>
            </div>
          </div>

          <div>
            <div class="card summary-card">
              <div class="summary-top">
                <h3>Ringkasan Checkout</h3>
                <p>Periksa kembali total belanja dan jumlah produk sebelum melanjutkan.</p>
              </div>

              <div class="summary-body">
                <div class="summary-row">
                  <span>Produk</span>
                  <strong>{{$produk->nama}}</strong>
                </div>

                <div class="summary-row">
                  <span>Harga Satuan</span>
                  <strong id="summaryUnitPrice">{{$produk->harga}}</strong>
                </div>

                <div class="summary-row">
                  <span>Jumlah</span>
                  <strong id="summaryQty">{{ old('qty', 1) }}</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                  <div>
                    <span>Total Pembayaran</span>
                  </div>
                  <strong  id="summaryTotal">Rp {{ number_format($produk->harga * old('qty', 1), 0, ',', '.') }}</strong>
                </div>

                <div class="secure-note">
                  <span>🔒</span>
                  <div>
                    Data pesanan Anda akan diproses dengan aman. Pastikan data penerima dan jumlah produk telah sesuai.
                  </div>
                </div>

                <button type="submit" class="checkout-btn">Checkout Sekarang</button>

                <div class="mini-note">
                  Dengan melanjutkan, Anda menyetujui proses pemesanan berdasarkan data yang telah diisi.
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  
  </main>

  <script>
    const qtyInput = document.getElementById('qty');
    const minusBtn = document.getElementById('minusQty');
    const plusBtn = document.getElementById('plusQty');
    const summaryQty = document.getElementById('summaryQty');
    const summaryTotal = document.getElementById('summaryTotal');

    const unitPrice = {{$produk->harga}};

    function formatRupiah(number) {
      return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function updateSummary() {
      let qty = parseInt(qtyInput.value) || 1;

      if (qty < 1) {
        qty = 1;
        qtyInput.value = 1;
      }

      const total = unitPrice * qty;
      summaryQty.textContent = qty;
      summaryTotal.textContent = formatRupiah(total);
    }

    minusBtn.addEventListener('click', function () {
      let qty = parseInt(qtyInput.value) || 1;
      if (qty > 1) {
        qtyInput.value = qty - 1;
        updateSummary();
      }
    });

    plusBtn.addEventListener('click', function () {
      let qty = parseInt(qtyInput.value) || 1;
      qtyInput.value = qty + 1;
      updateSummary();
    });

    qtyInput.addEventListener('input', updateSummary);

    // document.getElementById('checkoutForm').addEventListener('submit', function (e) {
    //   e.preventDefault();
    //   alert('Checkout berhasil diproses (demo tampilan).');
    // });
    // updateSummary();
  </script>
</body>
</html>