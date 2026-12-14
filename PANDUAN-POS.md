# KopiKita POS

Aplikasi POS dan inventaris berbasis Laravel 12 dengan layout Sneat Bootstrap.

## Menjalankan lokal

1. Buka terminal di folder proyek.
2. Jalankan migrasi dan data awal: php artisan migrate --seed
3. Jalankan server lokal: php artisan serve
4. Buka http://127.0.0.1:8000.

Database bawaan memakai SQLite pada database/database.sqlite. Nilai koneksi bisa diganti di file .env.

## Akun demo

Kata sandi untuk setiap akun adalah password.

| Role | Email |
| --- | --- |
| Admin / Owner | admin@kopikita.id |
| Kasir | kasir@kopikita.id |
| Dapur / Barista | dapur@kopikita.id |

## Pembayaran sandbox

Checkout pelanggan memiliki mode demo lokal yang dapat digunakan tanpa kredensial. Untuk memanggil Midtrans Snap Sandbox, isi MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY, dan MIDTRANS_SIGNATURE_KEY di file .env, lalu atur URL notifikasi Midtrans ke /payment/notification. URL sandbox bisa dioverride lewat MIDTRANS_SNAP_URL, MIDTRANS_SNAP_JS_URL, dan MIDTRANS_STATUS_URL.

## Alur utama

- Admin mengelola kategori, menu, bahan baku, supplier, meja QR, pengguna, dan resep menu.
- Restock mencatat supplier, rincian pembelian, serta menambah stok bahan.
- Pelanggan memesan dari tautan QR meja tanpa login.
- Kasir membuat order manual atau mengonfirmasi pembayaran tunai order QR.
- Pembayaran terkonfirmasi memotong bahan sesuai resep satu kali.
- Dapur mengubah status dari antre, dimasak, siap saji, hingga selesai.
- Admin memantau omzet, metode pembayaran, stok minimum, dan menu terlaris serta mengekspor laporan CSV.
