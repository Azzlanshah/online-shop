# Toko Online (Online Shop)

Website toko online modern yang dibangun menggunakan Laravel 8 dan Tailwind CSS. Proyek ini dibuat untuk memenuhi kebutuhan jual-beli secara digital dengan antarmuka yang bersih dan responsif.

## ✨ Fitur Utama
- **Katalog Produk**: Menampilkan daftar barang dengan foto, deskripsi, harga, dan stok.
- **Filter Kategori**: Memudahkan pengguna mencari barang berdasarkan kategori tertentu.
- **Desain Responsif**: Tampilan otomatis menyesuaikan di layar HP, tablet, maupun laptop.
- **Form Kontak**: Fitur untuk pengunjung mengirim pesan langsung ke email admin.

## 🛠️ Teknologi yang Digunakan
- **Backend**: Laravel 8 (PHP)
- **Frontend**: Tailwind CSS
- **Database**: MySQL

## ⚙️ Cara Menjalankan Proyek di Komputer Lokal
1. Unduh atau *clone* repository ini: `git clone https://github.com/Azzlanshah/online-shop.git`
2. Install semua kebutuhan proyek: `composer install` dan `npm install`
3. Salin file `.env.example` menjadi `.env` lalu atur koneksi database Anda.
4. Buat tabel dan isi data awal: `php artisan migrate --seed`
5. Jalankan website: `php artisan serve`
