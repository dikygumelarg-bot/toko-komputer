<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Produk - ESBE COMPUTER</title>
  <style>
    :root {
      --bg: #f4f7fb;
      --surface: #ffffff;
      --surface-2: #f8fafc;
      --line: #e2e8f0;
      --text: #0f172a;
      --muted: #64748b;
      --primary: #1d4ed8;
      --primary-dark: #1e40af;
      --success: #16a34a;
      --danger: #ef4444;
      --shadow-sm: 0 8px 24px rgba(15, 23, 42, 0.06);
      --shadow-md: 0 20px 40px rgba(15, 23, 42, 0.10);
      --radius: 24px;
      --radius-sm: 16px;
      --container: 1240px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Inter, Arial, sans-serif;
    }

    body {
      background: linear-gradient(180deg, #f8fbff 0%, #f2f6fb 100%);
      color: var(--text);
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    img {
      max-width: 100%;
      display: block;
    }

    button,
    input,
    textarea {
      font: inherit;
    }

    .container {
      width: min(var(--container), calc(100% - 32px));
      margin: 0 auto;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(16px);
      background: rgba(255,255,255,0.88);
      border-bottom: 1px solid rgba(226,232,240,0.85);
    }

    .topbar-inner {
      min-height: 78px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-logo {
      width: 48px;
      height: 48px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      font-size: 24px;
      color: white;
      background: linear-gradient(135deg, #0f172a, #1d4ed8);
      box-shadow: var(--shadow-sm);
    }

    .brand-text strong {
      display: block;
      font-size: 18px;
    }

    .brand-text span {
      color: var(--muted);
      font-size: 13px;
    }

    .top-link {
      padding: 11px 16px;
      border-radius: 12px;
      border: 1px solid var(--line);
      background: white;
      font-weight: 700;
      transition: 0.2s ease;
    }

    .top-link:hover {
      background: #eff6ff;
      border-color: #bfdbfe;
      color: var(--primary);
    }

    .page {
      padding: 30px 0 50px;
    }

    .page-header {
      margin-bottom: 24px;
    }

    .page-header h1 {
      font-size: clamp(28px, 4vw, 44px);
      line-height: 1.08;
      font-weight: 900;
      letter-spacing: -1px;
      margin-bottom: 10px;
    }

    .page-header p {
      color: var(--muted);
      font-size: 15px;
      max-width: 720px;
      line-height: 1.7;
    }

    .checkout-grid {
      display: grid;
      grid-template-columns: 1.45fr 0.9fr;
      gap: 24px;
      align-items: start;
    }

    .card {
      background: rgba(255,255,255,0.96);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow-sm);
    }

    .card-header {
      padding: 24px 24px 16px;
      border-bottom: 1px solid #edf2f7;
    }

    .card-header h2 {
      font-size: 22px;
      margin-bottom: 6px;
    }

    .card-header p {
      font-size: 14px;
      color: var(--muted);
    }

    .card-body {
      padding: 24px;
    }

    .product-box {
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 22px;
      align-items: start;
    }

    .product-media {
      background: linear-gradient(180deg, #f8fbff 0%, #edf4fb 100%);
      border: 1px solid var(--line);
      border-radius: 24px;
      min-height: 260px;
      padding: 22px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .product-media img {
      max-height: 190px;
      object-fit: contain;
    }

    .badges {
      position: absolute;
      top: 16px;
      left: 16px;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 800;
    }

    .badge-blue {
      background: #dbeafe;
      color: #1d4ed8;
    }

    .badge-dark {
      background: #0f172a;
      color: white;
    }

    .product-category {
      display: inline-block;
      margin-bottom: 8px;
      font-size: 12px;
      font-weight: 800;
      color: var(--primary);
      letter-spacing: 0.4px;
      text-transform: uppercase;
    }

    .product-name {
      font-size: 32px;
      line-height: 1.15;
      font-weight: 900;
      letter-spacing: -0.6px;
      margin-bottom: 10px;
    }

    .product-spec {
      color: var(--muted);
      font-size: 15px;
      line-height: 1.7;
      margin-bottom: 18px;
    }

    .product-meta {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      margin-bottom: 18px;
    }

    .meta-item {
      padding: 12px 14px;
      background: var(--surface-2);
      border: 1px solid var(--line);
      border-radius: 16px;
    }

    .meta-item strong {
      display: block;
      font-size: 14px;
      margin-bottom: 4px;
    }

    .meta-item span {
      color: var(--muted);
      font-size: 13px;
    }

    .price-highlight {
      display: inline-flex;
      flex-direction: column;
      gap: 4px;
      padding: 16px 18px;
      border-radius: 18px;
      background: #eff6ff;
      border: 1px solid #bfdbfe;
    }

    .price-highlight strong {
      font-size: 34px;
      line-height: 1;
      font-weight: 900;
      color: #0f172a;
      letter-spacing: -0.8px;
    }

    .price-highlight span {
      color: var(--muted);
      font-size: 13px;
    }

    .section-space {
      margin-top: 24px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-group.full {
      grid-column: 1 / -1;
    }

    label {
      font-size: 13px;
      font-weight: 800;
      color: #334155;
    }

    input,
    textarea {
      width: 100%;
      border: 1px solid var(--line);
      background: white;
      border-radius: 14px;
      padding: 13px 14px;
      font-size: 14px;
      color: var(--text);
      outline: none;
      transition: 0.2s ease;
    }

    input:focus,
    textarea:focus {
      border-color: #93c5fd;
      box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
    }

    textarea {
      min-height: 110px;
      resize: vertical;
    }

    .qty-box {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: white;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 10px;
      width: fit-content;
      margin-top: 10px;
    }

    .qty-btn {
      width: 42px;
      height: 42px;
      border: 0;
      border-radius: 12px;
      background: #eff6ff;
      color: var(--primary);
      font-size: 22px;
      font-weight: 800;
      cursor: pointer;
      transition: 0.2s ease;
    }

    .qty-btn:hover {
      background: #dbeafe;
    }

    .qty-input {
      width: 72px;
      text-align: center;
      font-weight: 800;
      padding: 10px;
    }

    .summary-card {
      position: sticky;
      top: 98px;
      overflow: hidden;
      box-shadow: var(--shadow-md);
    }

    .summary-top {
      padding: 24px;
      background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
      color: white;
    }

    .summary-top h3 {
      font-size: 22px;
      margin-bottom: 6px;
    }

    .summary-top p {
      color: rgba(255,255,255,0.82);
      font-size: 14px;
    }

    .summary-body {
      padding: 24px;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 14px;
      font-size: 14px;
      color: #334155;
    }

    .summary-row strong {
      color: var(--text);
    }

    .summary-divider {
      height: 1px;
      background: #e2e8f0;
      margin: 16px 0;
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 16px;
      margin-bottom: 18px;
    }

    .summary-total span {
      font-size: 14px;
      color: var(--muted);
    }

    .summary-total strong {
      font-size: 32px;
      line-height: 1;
      font-weight: 900;
      letter-spacing: -0.8px;
    }

    .secure-note {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      padding: 14px 16px;
      border-radius: 16px;
      background: #f8fafc;
      border: 1px solid var(--line);
      font-size: 13px;
      color: #475569;
      margin-bottom: 18px;
    }

    .checkout-btn {
      width: 100%;
      border: 0;
      cursor: pointer;
      padding: 16px 20px;
      border-radius: 16px;
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: white;
      font-size: 16px;
      font-weight: 900;
      box-shadow: 0 16px 28px rgba(37,99,235,0.28);
      transition: 0.22s ease;
    }

    .checkout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 20px 34px rgba(37,99,235,0.34);
    }

    .mini-note {
      margin-top: 12px;
      font-size: 12px;
      color: var(--muted);
      text-align: center;
    }

    @media (max-width: 1024px) {
      .checkout-grid {
        grid-template-columns: 1fr;
      }

      .summary-card {
        position: static;
      }
    }

    @media (max-width: 760px) {
      .product-box,
      .form-grid {
        grid-template-columns: 1fr;
      }

      .product-name {
        font-size: 26px;
      }

      .container {
        width: min(var(--container), calc(100% - 20px));
      }
    }
  </style>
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

        <a href="#" class="top-link">← Kembali</a>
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

      <form id="checkoutForm">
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
                    <img src="https://dummyimage.com/420x300/eaf2ff/0f172a&text=Produk+Komputer" alt="Produk">
                  </div>

                  <div>
                    <span class="product-category">KOMPONEN</span>
                    <h2 class="product-name">NVIDIA RTX 4070 Ti</h2>
                    <p class="product-spec">
                      VGA premium untuk gaming dan editing performa tinggi. Cocok untuk setup profesional dengan desain modern, cepat, dan stabil.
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
                      <strong id="productPrice">Rp 9.899.000</strong>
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
                    <label for="customer_name">Nama Lengkap</label>
                    <input type="text" id="customer_name" name="customer_name" placeholder="Masukkan nama lengkap">
                  </div>

                  <div class="form-group">
                    <label for="customer_email">Email</label>
                    <input type="email" id="customer_email" name="customer_email" placeholder="Masukkan email aktif">
                  </div>

                  <div class="form-group">
                    <label for="customer_phone">Nomor HP / WhatsApp</label>
                    <input type="text" id="customer_phone" name="customer_phone" placeholder="Contoh: 081234567890">
                  </div>

                  <div class="form-group full">
                    <label for="customer_address">Alamat Lengkap</label>
                    <textarea id="customer_address" name="customer_address" placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                  </div>

                  <div class="form-group full">
                    <label for="notes">Catatan Pesanan (Opsional)</label>
                    <textarea id="notes" name="notes" placeholder="Contoh: kirim sore hari, packing aman, dll"></textarea>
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
                  <strong>NVIDIA RTX 4070 Ti</strong>
                </div>

                <div class="summary-row">
                  <span>Harga Satuan</span>
                  <strong id="summaryUnitPrice">Rp 9.899.000</strong>
                </div>

                <div class="summary-row">
                  <span>Jumlah</span>
                  <strong id="summaryQty">1</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                  <div>
                    <span>Total Pembayaran</span>
                  </div>
                  <strong id="summaryTotal">Rp 9.899.000</strong>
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

    const unitPrice = 9899000;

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

    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
      e.preventDefault();
      alert('Checkout berhasil diproses (demo tampilan).');
    });

    updateSummary();
  </script>
</body>
<html>
        <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
