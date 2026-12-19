# easy-onlinepos

Toko online open source berbasis Laravel, dibuat untuk toko komputer namun mudah disesuaikan ke jenis toko lain.

> **Status: dalam pengembangan.** Belum siap dipakai untuk toko sungguhan. Fitur dan struktur database masih bisa berubah.

## Fitur saat ini

**Etalase (pengunjung)**
- [x] Beranda dengan pencarian, filter kategori, dan urutan harga
- [x] Halaman detail produk dan produk serupa
- [x] Tampilan responsif (HP, tablet, laptop)

**Akun**
- [x] Login dan daftar dengan tampilan khusus
- [x] Peran `admin` dan `customer`

**Panel admin**
- [x] Dashboard ringkasan (statistik, grafik penjualan, produk terlaris, pesanan terbaru)
- [x] Tambah, ubah, hapus produk dengan unggah gambar
- [x] Pencarian dan filter kategori produk

## Rencana pengembangan

- [ ] Keranjang belanja
- [ ] Checkout dan alamat pengiriman
- [ ] Kelola pesanan di admin (ubah status, kurangi stok otomatis)
- [ ] Riwayat pesanan pelanggan
- [ ] Kelola kategori dari panel admin
- [ ] Halaman Pengaturan Toko (nama, logo, kontak, warna)
- [ ] Spesifikasi produk komputer (merek, garansi, spesifikasi)
- [ ] Pembayaran: transfer manual dan COD, lalu Midtrans atau Xendit
- [ ] Ongkos kirim
- [ ] Installer otomatis (`store:install`, `install.bat`, `install.sh`) dengan nama toko, logo, dan akun admin sendiri
- [ ] Template kategori awal yang bisa disesuaikan
- [ ] Panduan pemasangan di server Linux dan Windows
- [ ] Laporan penjualan dan ekspor Excel/PDF
- [ ] Docker

## Teknologi

Laravel 13, Laravel Breeze (Blade), Tailwind CSS, Alpine.js, Chart.js, SQLite (bisa diganti MySQL).

## Menjalankan untuk pengembangan

Butuh PHP 8.3+, Composer, dan Node.js.

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows: type nul > database\database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run dev
```

Di terminal lain: `php artisan serve`, lalu buka http://127.0.0.1:8000.

### Akun untuk pengembangan

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |

Akun ini hanya untuk percobaan lokal. Jangan dipakai di server yang bisa diakses publik.

## Kontribusi

Proyek masih awal. Saran dan laporan masalah lewat Issues sangat dibantu.

## Lisensi

Dirilis di bawah [MIT License](LICENSE).