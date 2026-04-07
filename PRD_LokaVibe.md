Nama Produk: TERRA TRAIL – Toko Online Sepatu Hiking
Versi: 1.0
Tanggal: Februari 2026
Pemilik Produk: Alif Keyno
Deskripsi Singkat: Platform e-commerce khusus menjual sepatu pendakian gunung dengan 3 role pengguna: User (pelanggan), Petugas/Staff, dan Admin. Fokus pada pengalaman belanja mudah, manajemen order, verifikasi pembayaran, pengiriman (JNE/JNT), dan laporan penjualan.
1. Tujuan dan Ruang Lingkup

Menyediakan website e-commerce yang fokus pada sepatu gunung/hiking.
Mendukung pembayaran via transfer bank dan QRIS.
Memberikan dashboard terpisah untuk Admin (strategis) dan Petugas (operasional).
Memastikan alur order dari pembelian → verifikasi → packing → pengiriman berjalan lancar.
Out of scope (untuk MVP): Integrasi payment gateway otomatis penuh, fitur chat support, program loyalitas, multi-vendor.

2. Role Pengguna dan Hak Akses

Role,Deskripsi Utama,Fitur Utama yang Diakses
User,Pelanggan / pembeli,"Registrasi, login, browsing, cart, checkout, riwayat order"
Petugas/Staff,"Operator harian (verifikasi, update order, kirim barang)","Dashboard operasional, incoming order, verify payment, update order, process shipment, report sederhana"
Admin,Pengelola keseluruhan,"Semua fitur Petugas + manage product, manage staff, dashboard analitik lengkap, order history"

3. Fitur Utama
3.1 Fitur User (Frontend Pelanggan)

Registrasi & Login (email/password, nama, alamat, nomor HP).
Katalog produk: filter (ukuran, merek, harga), pencarian, detail produk (foto, deskripsi, stok).
Keranjang belanja & Checkout.
Metode pembayaran: Transfer bank (manual upload bukti), QRIS.
Halaman Riwayat Pesanan & tracking status.

3.2 Dashboard Admin

Ringkasan: Pendapatan bulanan, total transaksi bulan ini, rata-rata penjualan/hari.
Manage Product: Tambah/edit/hapus produk (nama, harga, stok, foto, deskripsi).
Order History: Daftar semua pesanan (filter tanggal/status).
Manage Staff: Tambah/edit/hapus akun petugas.

3.3 Dashboard & Fitur Petugas/Staff
Dashboard Petugas:

Total penjualan hari ini.
Pesanan masuk hari ini.
Produk yang dipesan.
Pending verification.
Recent Orders (tabel): Order ID | Customer | Product | Total | Status.

Manage Transaction:

Tabel Order List: Transaction ID | Date | Customer | Product | Qty | Total | Payment Method | Status | Action.
Tombol export data (CSV/Excel).

View Product:

Hanya melihat daftar produk (read-only).

Incoming Orders:

3 kotak ringkasan: Pending Confirmation | Confirmed Today | Total Orders Today.
Tabel order list (mirip manage transaction, fokus Order ID).

Verify Payment:

3 kotak ringkasan: Pending Verification | Verified Today | Rejected Today.
Tabel Payment List: mirip incoming orders + Action (Konfirmasi / Tolak pembayaran).

Update Order:

Update status pesanan: Proses → Dikemas → Siap Kirim → Dikirim.

Process Shipment:

Lihat pesanan yang sudah “Siap Kirim”.
Pilih kurir: JNE / JNT.
Input nomor resi, update status menjadi “Dikirim”.

Report (tersedia untuk Petugas & Admin):

Pendapatan per bulan, total transaksi per bulan, pendapatan per hari.
Grafik Revenue Overview.
Tabel Top Selling Product.
Tabel Low Stock Alert (stok < 10).
Tabel Order List (hanya status Confirmed): Transaction ID | Date | Customer | Product | Qty | Total Amount | Status.

4. Persyaratan Non-Fungsional

Bahasa: Indonesia (default), mata uang IDR.
Desain: Responsif (mobile & desktop), tema outdoor/earthy (hijau-cokelat).
Keamanan: Role-based access, HTTPS, validasi input, enkripsi password.
Integrasi: Payment (QRIS + virtual account bank), API kurir JNE/JNT (untuk resi & tracking).
Export Data: CSV/Excel di semua tabel penting.
Performa: Loading halaman < 3 detik, dukung minimal 100 user simultan (awal).
Database: Simpan user, produk, order, transaksi, stok, log aktivitas.

5. Prioritas Fitur (untuk MVP)
Must Have:

Autentikasi 3 role.
Belanja user + pembayaran manual (transfer/QRIS).
Dashboard Admin & Petugas dasar.
Verifikasi pembayaran & update status order.
Manage produk & stok.
Report sederhana + low stock alert.

Nice to Have (setelah MVP):

Grafik interaktif di report.
Notifikasi email/SMS untuk user & staff.
Filter lanjutan di semua tabel.
Upload multiple foto produk.