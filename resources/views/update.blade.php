<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Produk</title>
  <style>
    :root {
      --bg: #f5f7f6;
      --card: #ffffff;
      --soft: #f1f6f4;
      --primary: #5f8f87;
      --primary-dark: #446f69;
      --text: #243330;
      --muted: #70807c;
      --border: #dbe7e2;
      --danger: #d65b5b;
      --shadow: 0 14px 34px rgba(46, 79, 70, 0.08);
    }

    * {
      box-sizing: border-box;
      font-family: Inter, Arial, sans-serif;
    }

    body {
      margin: 0;
      background: linear-gradient(135deg, #eef4f1, #f9fbfa);
      color: var(--text);
      padding: 36px 20px;
    }

    .container {
      max-width: 920px;
      margin: 0 auto;
    }

    .header {
      margin-bottom: 24px;
    }

    .header h1 {
      margin: 0 0 10px;
      font-size: 34px;
      font-weight: 800;
    }

    .header p {
      margin: 0;
      color: var(--muted);
      font-size: 15px;
      line-height: 1.6;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 24px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .card-head {
      padding: 24px 28px 10px;
    }

    .card-head h2 {
      margin: 0 0 6px;
      font-size: 24px;
    }

    .card-head p {
      margin: 0;
      color: var(--muted);
      font-size: 14px;
    }

    .card-body {
      padding: 20px 28px 28px;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .full {
      grid-column: 1 / -1;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    label {
      font-size: 14px;
      font-weight: 700;
      color: #324643;
    }

    input,
    select,
    textarea {
      width: 100%;
      border: 1px solid var(--border);
      background: #fbfdfc;
      border-radius: 14px;
      padding: 14px 15px;
      font-size: 14px;
      color: var(--text);
      outline: none;
      transition: .2s ease;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(95, 143, 135, 0.12);
      background: #fff;
    }

    textarea {
      min-height: 130px;
      resize: vertical;
    }

    .image-box {
      border: 1.5px dashed #bfd2cb;
      background: linear-gradient(180deg, #f9fcfb, #f2f8f5);
      border-radius: 18px;
      padding: 16px;
    }

    .image-wrap {
      display: flex;
      gap: 16px;
      align-items: center;
      flex-wrap: wrap;
    }

    .preview {
      width: 130px;
      height: 130px;
      border-radius: 18px;
      border: 1px solid var(--border);
      background: #dde9e4;
      object-fit: cover;
      display: block;
    }

    .image-info h4 {
      margin: 0 0 8px;
      font-size: 15px;
    }

    .image-info p {
      margin: 0 0 14px;
      font-size: 13px;
      color: var(--muted);
      line-height: 1.6;
      max-width: 460px;
    }

    .btn-row {
      display: flex;
      gap: 12px;
      margin-top: 24px;
      flex-wrap: wrap;
    }

    .btn {
      border: none;
      border-radius: 12px;
      padding: 13px 18px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      transition: .2s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .btn-primary {
      background: var(--primary);
      color: #fff;
      box-shadow: 0 10px 18px rgba(95, 143, 135, 0.22);
    }

    .btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }

    .btn-light {
      background: #fff;
      color: var(--text);
      border: 1px solid var(--border);
    }

    .btn-danger {
      background: #fff1f1;
      color: var(--danger);
      border: 1px solid #f4d3d3;
    }

    .helper {
      font-size: 12px;
      color: var(--muted);
    }

    .error {
      font-size: 12px;
      color: var(--danger);
      margin-top: -2px;
    }

    @media (max-width: 720px) {
      .grid {
        grid-template-columns: 1fr;
      }

      .container {
        max-width: 100%;
      }

      .card-head,
      .card-body {
        padding-left: 18px;
        padding-right: 18px;
      }

      .header h1 {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Edit Produk</h1>
      <p>Perbarui informasi produk dengan form yang rapi, nyaman dilihat, dan siap dipakai pada halaman dashboard Laravel.</p>
    </div>

    <div class="card">
      <div class="card-head">
        <h2>Form Edit</h2>
        <p>Ubah nama, kategori, deskripsi, harga, dan gambar produk sesuai kebutuhan.</p>
      </div>

      <div class="card-body">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="grid">
            <div class="field full">
              <label for="nama">Nama Produk</label>
              <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $product->nama) }}"
                placeholder="Masukkan nama produk"
              >
              @error('nama')
                <small class="error">{{ $message }}</small>
              @enderror
            </div>

            <div class="field">
              <label for="category_id">Category ID</label>
              <select id="category_id" name="category_id">
                <option value="">Pilih category</option>
                @foreach ($category as $item)
                  <option value="{{ $item->id }}" {{ old('category_id', $product->category_id) == $item->id ? 'selected' : '' }}>
                    {{ $item->kategori }}
                  </option>
                @endforeach
              </select>
              @error('category_id')
                <small class="error">{{ $message }}</small>
              @enderror
            </div>

            <div class="field">
              <label for="harga">Harga</label>
              <input
                type="number"
                id="harga"
                name="harga"
                value="{{ old('harga', $product->harga) }}"
                placeholder="Contoh: 150000"
              >
              @error('harga')
                <small class="error">{{ $message }}</small>
              @enderror
            </div>

            <div class="field full">
              <label for="deskripsi">Deskripsi</label>
              <textarea
                id="deskripsi"
                name="deskripsi"
                placeholder="Masukkan deskripsi produk"
              >{{ old('deskripsi', $product->deskripsi) }}</textarea>
              @error('deskripsi')
                <small class="error">{{ $message }}</small>
              @enderror
            </div>

            <div class="field full">
              <label for="gambar">Gambar Produk</label>
              <div class="image-box">
                <div class="image-wrap">
                  <img
                    src="{{ $product->gambar ? asset('storage/' . $product->gambar) : 'https://via.placeholder.com/130x130?text=Preview' }}"
                    alt="Preview Gambar"
                    class="preview"
                  >

                  <div class="image-info">
                    <h4>Upload gambar baru</h4>
                    <p>Pilih file JPG, PNG, atau WEBP. Kosongkan field ini jika kamu tidak ingin mengganti gambar produk yang lama.</p>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <div class="helper">Maksimal ukuran file menyesuaikan validasi backend.</div>
                    @error('gambar')
                      <small class="error">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="btn-row">
            <button type="submit" class="btn btn-primary">Update Produk</button>
            <a href="{{ route('dashboard') }}" class="btn btn-light">Kembali</a>
            <button type="reset" class="btn btn-danger">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
