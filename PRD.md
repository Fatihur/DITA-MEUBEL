
# **PRODUCT REQUIREMENTS DOCUMENT (PRD)**

## **Sistem Pelayanan dan Pengolahan Data Stok Barang – Toko Dita Elektronik dan Meubel**

---

## **1. Latar Belakang**

Toko Dita Elektronik dan Meubel merupakan toko yang menjual berbagai produk elektronik dan perabot rumah tangga. Proses pendataan stok barang masih dilakukan secara manual menggunakan buku catatan. Metode manual tersebut menimbulkan beberapa permasalahan, antara lain:

* Kesalahan pencatatan stok (human error)
* Keterlambatan proses pelaporan stok
* Tidak adanya informasi jumlah stok secara real-time
* Sulit memonitor barang hampir habis atau sudah habis
* Pengaruh negatif terhadap efisiensi kerja dan kualitas pelayanan kepada pelanggan

Untuk mengatasi masalah tersebut, dibutuhkan sebuah sistem pelayanan dan pengolahan data stok barang yang terintegrasi, cepat, akurat, dan mudah digunakan oleh pemilik maupun kasir.

---

## **2. Tujuan Pengembangan Sistem**

Sistem ini dibangun dengan tujuan:

1. Mengotomatisasi pencatatan dan pengelolaan stok barang.
2. Menyediakan informasi stok secara real-time dan akurat.
3. Mempermudah pemilik dalam memantau barang habis atau menipis.
4. Mempercepat proses transaksi penjualan oleh kasir.
5. Meningkatkan efisiensi operasional dan kualitas pelayanan toko.

---

## **3. Ruang Lingkup Sistem**

Sistem mencakup:

* Pencatatan data barang
* Manajemen stok masuk dan stok keluar
* Transaksi penjualan
* Monitoring stok barang
* Manajemen akun pengguna

Pengguna sistem terdiri dari:

1. **Pemilik Toko**
2. **Kasir**

---

## **4. User Persona**

### **4.1 Pemilik Toko**

* Mengawasi seluruh stok barang
* Membuat keputusan pembelian barang baru
* Memerlukan laporan stok dan transaksi

### **4.2 Kasir**

* Melakukan transaksi penjualan
* Tidak memiliki akses ke pengaturan atau data sensitif pemilik

---

## **5. Fitur Utama Sistem**

### **5.1 Fitur Pemilik Toko**

#### **1. Lihat Dashboard**

* Ringkasan total barang
* Barang hampir habis
* Grafik penjualan
* Aktivitas terakhir

#### **2. Kelola Data Barang**

* Tambah, ubah, hapus barang
* Input detail barang: nama, kategori, harga, satuan, supplier, kode barang
* Upload foto barang (opsional)

#### **3. Input Stok Barang**

* Input stok masuk
* Edit stok secara manual jika diperlukan (dengan log perubahan)
* Riwayat stok masuk

#### **4. Lihat Sisa Stok Barang**

* Daftar seluruh barang beserta jumlah stok
* Pencarian dan filter berdasarkan kategori

#### **5. Monitoring Barang Habis**

* Notifikasi barang hampir habis
* Daftar barang yang stoknya < batas minimum
* Pengingat pembelian barang

#### **6. Kelola Akun**

* Kelola akun kasir (tambah, ubah, reset password)
* Ganti password pemilik
* Kelola role dan hak akses

---

### **5.2 Fitur Kasir**

#### **1. Transaksi Penjualan**

* Input barang yang dibeli pelanggan
* Penghitungan otomatis total harga
* Update stok otomatis setelah transaksi
* Cetak struk / generate nota digital
* Riwayat transaksi kasir

---

## **6. Alur Sistem (High-Level Flow)**

### **6.1 Alur Pengelolaan Stok**

Pemilik → Tambah Data Barang → Input Stok Masuk → Stok Tercatat → Kasir Mengurangi Stok via penjualan → Stok Berkurang → Pemilik Monitor Stok

### **6.2 Alur Transaksi Penjualan**

Kasir → Input Barang → Sistem Hitung Total → Kasir Selesaikan Transaksi → Sistem Kurangi Stok → Transaksi Tersimpan

---

## **7. Kebutuhan Fungsional (Functional Requirements)**

### **FR-01** Sistem harus dapat menampilkan dashboard berisi ringkasan stok dan penjualan.

### **FR-02** Sistem harus menyediakan fitur CRUD untuk data barang.

### **FR-03** Sistem harus mencatat stok masuk dan mengupdate jumlah stok.

### **FR-04** Sistem harus mengurangi stok secara otomatis ketika penjualan dilakukan.

### **FR-05** Sistem harus memberikan notifikasi barang hampir habis.

### **FR-06** Sistem harus menyimpan riwayat transaksi penjualan.

### **FR-07** Sistem harus menyediakan fitur login untuk pemilik dan kasir dengan role yang berbeda.

---

## **8. Kebutuhan Non-Fungsional (Non-Functional Requirements)**

### **NFR-01 – Usability**

Antarmuka mudah digunakan oleh pengguna awam.

### **NFR-02 – Performance**

Respon sistem maksimal 2 detik untuk setiap permintaan.

### **NFR-03 – Security**

* Akses berdasarkan role
* Password terenkripsi
* Validasi input

### **NFR-04 – Availability**

Sistem dapat digunakan selama jam operasional (± 12 jam/hari).

### **NFR-05 – Maintainability**

Struktur kode modular sehingga mudah diperbaiki atau dikembangkan.

---

## **9. Batasan Sistem**

* Sistem tidak mencakup integrasi pembayaran digital (opsional di masa depan).
* Sistem digunakan secara lokal atau berbasis web sesuai kebutuhan pemilik.
* Supplier tidak masuk sebagai pengguna sistem.

---

## **10. Output Sistem**

* Laporan stok barang
* Laporan transaksi harian/bulanan
* Notifikasi stok habis
* Struk transaksi

---

## **11. Indikator Keberhasilan Sistem**

* Pengurangan kesalahan pencatatan stok ≥ 80%
* Waktu cek stok berkurang hingga < 1 menit
* Transaksi kasir lebih cepat dan akurat
* Pemilik dapat melihat stok real-time kapan saja


