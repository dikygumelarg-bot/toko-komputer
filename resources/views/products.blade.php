<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight" style="margin-bottom: 4px;">
                    Manajemen Produk
                </h2>
                <p style="color: #6f7f7c; font-size: 14px; margin: 0;">kelola produk anda disini</p>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button class="btn btn-light" style="border: 1px solid #dde7e3; background: white; padding: 10px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">Ekspor Data</button>
                <button class="btn btn-primary" style="background: #5c8d89; color: white; border: none; padding: 10px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 10px 20px rgba(92,141,137,0.22);">+ Tambah Produk</button>
            </div>
        </div>
    </x-slot>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CRUD Produk</title>
   <link rel="stylesheet" href="{{asset('build/assets/css/product.css')}}">
</head>
<body>
  <div class="container">

    <div class="dashboard">
      <!-- KIRI: Daftar Produk (search, stats, tabel) -->
      <div class="card">
        <div class="card-header">
          <div>
            <h2>Daftar Produk</h2>
            <p>Tampilan list data produk untuk proses create, read, update, dan delete.</p>
          </div>
        </div>
        <div class="card-body">
          <div class="stats">
            <div class="stat-box">
              <span>Total Produk</span>
              <strong>{{$total}}</strong>
            </div>
            <div class="stat-box">
              <span>Kategori Aktif</span>
              <strong>12</strong>
            </div>
            <div class="stat-box">
              <span>Draft / Pending</span>
              <strong>08</strong>
            </div>
          </div>

          <div class="toolbar">
            <form action="{{ route('products.index') }}" method="GET" class="toolbar-form">
              <div class="search-box">
                <input 
                  type="text" 
                  name="keyword" 
                  value="{{ request('keyword') }}"
                  placeholder="Cari nama produk..." 
                />
                <button type="submit" class="btn btn-primary">Cari</button>
              </div>

              <div class="filter-wrap">
                <select name="category_id">
                  <option value="">Semua Kategori</option>
                  @foreach ($category as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                      {{ $cat->kategori }}
                    </option>
                  @endforeach
                </select>

                <select name="sort">
                  <option value="">Urutkan</option>
                  <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                  <option value="harga_tertinggi" {{ request('sort') == 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                  <option value="harga_terendah" {{ request('sort') == 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                </select>
              </div>
            </form>
          </div>

          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Category nama</th>
                  <th>Deskripsi</th>
                  <th>Harga</th>
                  <th>Gambar</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              @foreach ($produks as $products )
              <tbody>
                <tr>
                  <td>
                    <div class="product-cell">
                      <div class="product-image">
                        <img src=" {{ asset('image/' . $products->gambar)}}" alt="">
                      </div>
                      <div class="product-info">
                        <h4>{{$products->nama}}</h4>
                        <p>{{$products->id}}</p>
                      </div>
                    </div>
                  </td>
                  <td><span class="badge">{{$products->category?->kategori}}</span></td>
                  <td>{{$products->deskripsi}}</td>
                  <td class="price">{{ number_format($products->harga, 0, ',', '.')}}</td>
                  <td><span class="badge">Tersedia</span></td>
                  <td>
                    <div class="action-group">
                      <button class="btn-sm view">Lihat</button>
                      <form action="{{route('products.edit', $products->id)}}">
                        <button class="btn-sm edit">Edit</button>
                      </form>
                      <form action="{{route('products.destroy', $products->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn-sm delete">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              </tbody>
              @endforeach
            </table>
          </div>

          <div class="footer-note">UI ini dibuat hanya dengan HTML dan CSS, cocok untuk mockup dashboard CRUD.</div>
        </div>
      </div>

      <!-- KANAN: Form Produk & Keterangan -->
      <div class="card">
        <div class="card-header">
          <div>
            <h2>Form Produk</h2>
            <p>Isi data nama, kategori, deskripsi, harga, dan gambar produk.</p>
          </div>
        </div>
        <div class="card-body">
          <form action="{{route('products.store')}}" method="POST">
            @csrf
            <div class="form-grid">
              <div class="form-group full">
                <label>Nama Produk</label>
                <input type="text" name="nama" placeholder="Masukkan nama produk" />
              </div>

              <div class="form-group">
                <label>Category Nama</label>
                <select name="category_id">
                  <option>category_nama </option>
                  @foreach ($category as $item)
                  <option value="{{$item->id}}">{{$item->kategori}}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" placeholder="Contoh: 150000" />
              </div>

              <div class="form-group full">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Masukkan deskripsi produk"></textarea>
              </div>

              <div class="form-group full">
                <label>Gambar Produk</label>
                <div class="upload-box">
                  <div class="image-preview">
                    <div class="image-thumb">Preview Gambar</div>
                    <div class="upload-info">
                      <h4>Upload file gambar</h4>
                      <p>Gunakan format JPG, PNG, atau WEBP. Area ini dibuat sebagai tampilan UI untuk upload gambar produk.</p>
                      <button type="button" class="btn btn-light">Pilih Gambar</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan Produk</button>
              <button type="reset" class="btn btn-light">Reset Form</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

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
