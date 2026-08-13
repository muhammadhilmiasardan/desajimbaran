# Product Requirements Document (PRD)
## Website Informasi Desa

**Nama Proyek:** Website Informasi dan Administrasi Konten Desa  
**Nama Desa:** `Jimbaran`  
**Jenis Proyek:** Proyek KKN / Nonkomersial  
**Status Dokumen:** Draft v1.0  
**Tanggal:** 3 Agustus 2026  
**Pemilik Produk:** Pemerintah Desa `Jimbaran`  
**Pengembang:** Tim KKN / `[Nama Pengembang]`

---

## 1. Ringkasan Produk

Website Informasi Desa adalah aplikasi web yang digunakan untuk menyampaikan informasi resmi desa kepada masyarakat dan membantu perangkat desa mengelola konten secara mandiri melalui halaman administrasi berbasis browser.

Website dapat diakses melalui komputer, laptop, tablet, maupun telepon seluler tanpa memerlukan instalasi aplikasi khusus pada perangkat milik desa ataupun masyarakat.

Sistem memiliki dua kelompok pengguna utama:

1. **Admin Desa**, yaitu perangkat desa yang memiliki akun untuk mengelola seluruh konten website.
2. **Masyarakat Umum**, yaitu pengunjung yang dapat mengakses informasi publik tanpa harus membuat akun atau login.

Aplikasi dikembangkan menggunakan Laravel, Blade, Filament, Bootstrap, dan MySQL/MariaDB serta ditempatkan pada hosting online.

---

## 2. Latar Belakang

Informasi desa sering kali tersebar melalui media sosial, grup pesan, papan pengumuman, atau penyampaian lisan. Cara tersebut menyebabkan informasi sulit dicari kembali, tidak selalu terdokumentasi, dan belum tentu dapat diakses oleh seluruh masyarakat.

Website desa dibutuhkan sebagai pusat informasi resmi yang:

- Mudah diakses dari berbagai perangkat.
- Tidak memerlukan instalasi aplikasi khusus.
- Dapat dikelola oleh perangkat desa tanpa kemampuan teknis tingkat lanjut.
- Menyimpan berita, pengumuman, dokumen, agenda, dan informasi desa secara terstruktur.
- Dapat dilanjutkan penggunaannya setelah kegiatan KKN selesai.

---

## 3. Tujuan Produk

### 3.1 Tujuan Utama

- Menyediakan pusat informasi resmi Desa `Jimbaran`.
- Memudahkan masyarakat memperoleh informasi desa.
- Memungkinkan perangkat desa memperbarui konten secara mandiri.
- Membuat dokumentasi kegiatan dan informasi desa lebih tertata.
- Menyediakan sistem yang ringan, responsif, dan mudah dipelihara.

### 3.2 Indikator Keberhasilan

Produk dianggap berhasil apabila:

- Website publik dapat diakses melalui browser pada komputer dan telepon seluler.
- Admin dapat login dan mengelola konten tanpa mengubah kode program.
- Berita, pengumuman, agenda, dokumen, galeri, perangkat desa, dan potensi desa dapat ditampilkan.
- Konten dapat diterbitkan, diperbarui, dinonaktifkan, dan dihapus.
- Website dapat digunakan tanpa instalasi PHP, XAMPP, Laravel, atau aplikasi khusus di komputer desa.
- Website tetap dapat digunakan dan dipelihara setelah masa KKN berakhir.

---

## 4. Ruang Lingkup Produk

### 4.1 Termasuk dalam MVP

Versi awal atau Minimum Viable Product mencakup:

- Halaman beranda.
- Profil desa.
- Visi dan misi.
- Sejarah desa.
- Struktur pemerintahan desa.
- Daftar perangkat desa.
- Berita desa.
- Pengumuman.
- Agenda kegiatan.
- Potensi desa.
- Galeri foto.
- Dokumen publik.
- Kontak dan lokasi desa.
- Formulir pesan atau aspirasi masyarakat.
- Halaman login admin.
- Dashboard admin.
- Pengelolaan seluruh konten utama.
- Pengaturan identitas website.
- Pengelolaan akun admin.
- Tampilan responsif.
- Optimasi dasar mesin pencari.
- Backup dasar database dan file unggahan.

### 4.2 Tidak Termasuk dalam MVP

Fitur berikut tidak menjadi bagian versi awal:

- Aplikasi Android atau iOS.
- Akun masyarakat.
- Sistem surat-menyurat online lengkap.
- Pembayaran atau transaksi online.
- Integrasi kependudukan nasional.
- Integrasi SSO pemerintah.
- Chat langsung.
- Notifikasi WhatsApp otomatis.
- Sistem antrean pelayanan.
- Sistem administrasi keuangan desa.
- Portal layanan mandiri warga.
- Microservices.
- API publik.
- Peta GIS kompleks.
- Sistem analitik tingkat lanjut.

Fitur tersebut dapat dipertimbangkan pada tahap pengembangan selanjutnya apabila terdapat kebutuhan, anggaran, dan penanggung jawab pemeliharaan.

---

## 5. Pengguna dan Hak Akses

### 5.1 Masyarakat Umum

Masyarakat tidak memerlukan akun.

Hak akses:

- Melihat halaman beranda.
- Membaca berita dan pengumuman.
- Melihat agenda.
- Melihat profil dan perangkat desa.
- Melihat potensi desa.
- Melihat galeri.
- Mengunduh dokumen publik.
- Mengakses alamat, peta, dan kontak desa.
- Mengirim pesan atau aspirasi melalui formulir.

### 5.2 Admin Desa

Admin harus login.

Hak akses:

- Mengakses dashboard admin.
- Menambah, membaca, mengubah, menerbitkan, menonaktifkan, dan menghapus konten.
- Mengunggah gambar dan dokumen.
- Mengelola perangkat desa.
- Mengelola berita, pengumuman, agenda, galeri, potensi, dan dokumen.
- Membaca dan mengubah status pesan masyarakat.
- Mengubah identitas dan pengaturan website.
- Mengelola akun admin lain apabila diberikan hak superadmin.

### 5.3 Superadmin

Superadmin merupakan admin dengan hak tambahan:

- Membuat akun admin.
- Mengubah akun admin.
- Menonaktifkan akun admin.
- Mengatur peran admin.
- Mengakses seluruh modul.
- Mengelola konfigurasi utama.

Untuk versi sederhana, satu akun superadmin dan beberapa akun admin sudah mencukupi.

---

## 6. Persona Pengguna

### 6.1 Persona Admin

**Nama contoh:** Sekretaris Desa  
**Kemampuan teknis:** Dasar  
**Perangkat:** Komputer kantor, laptop, atau telepon seluler  
**Kebutuhan:**

- Mengunggah berita tanpa memahami kode.
- Mengganti foto dan informasi.
- Mengunggah dokumen PDF.
- Melihat pesan masyarakat.
- Mengelola website melalui browser.

### 6.2 Persona Masyarakat

**Nama contoh:** Warga Desa  
**Kemampuan teknis:** Beragam  
**Perangkat:** Mayoritas telepon seluler  
**Kebutuhan:**

- Menemukan informasi dengan cepat.
- Membaca pengumuman terbaru.
- Mengunduh dokumen.
- Mengetahui kontak desa.
- Melihat agenda dan kegiatan desa.

---

## 7. Arsitektur Sistem

### 7.1 Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel |
| Halaman publik | Blade Template |
| Dashboard admin | Filament |
| Antarmuka | Bootstrap 5 dan CSS |
| Database pengembangan | SQLite atau MySQL |
| Database produksi | MySQL/MariaDB |
| Penyimpanan file | Local storage pada server |
| Web server | Apache atau Nginx |
| Hosting | Shared hosting/VPS yang mendukung PHP |
| Version control | Git |
| Repository | GitHub/GitLab |

### 7.2 Pola Akses

```text
Masyarakat
    |
    v
Browser
    |
    v
Website Publik Laravel
    |
    v
Blade View
    |
    v
Database
```

```text
Admin Desa
    |
    v
Browser
    |
    v
Halaman /admin
    |
    v
Login
    |
    v
Filament Admin Panel
    |
    v
Database dan Penyimpanan File
```

### 7.3 Kebutuhan Perangkat Desa

Komputer atau laptop desa tidak perlu dipasang:

- PHP.
- Laravel.
- MySQL.
- Composer.
- Node.js.
- XAMPP.
- Source code.
- Aplikasi desktop khusus.

Perangkat desa hanya memerlukan:

- Browser modern.
- Koneksi internet.
- Alamat halaman admin.
- Akun dan kata sandi.

---

## 8. Struktur Informasi Website

### 8.1 Menu Publik

```text
Beranda
├── Ringkasan Desa
├── Sambutan Kepala Desa
├── Berita Terbaru
├── Pengumuman Terbaru
├── Agenda Terdekat
├── Potensi Unggulan
└── Kontak Singkat

Profil Desa
├── Sejarah
├── Visi dan Misi
├── Kondisi Geografis
├── Demografi
└── Struktur Organisasi

Pemerintahan Desa
├── Kepala Desa
├── Perangkat Desa
└── Badan Permusyawaratan Desa

Informasi
├── Berita
├── Pengumuman
└── Agenda

Potensi Desa
├── UMKM
├── Pertanian
├── Wisata
└── Produk Unggulan

Galeri

Dokumen

Kontak
```

### 8.2 Menu Admin

```text
Dashboard
├── Berita
├── Pengumuman
├── Agenda
├── Perangkat Desa
├── Potensi Desa
├── Galeri
├── Dokumen
├── Pesan Masyarakat
├── Halaman Statis
├── Pengaturan Website
└── Akun Admin
```

---

## 9. Kebutuhan Fungsional

## 9.1 Beranda

Sistem harus:

- Menampilkan nama dan logo desa.
- Menampilkan gambar utama atau hero.
- Menampilkan sambutan singkat kepala desa.
- Menampilkan berita terbaru.
- Menampilkan pengumuman aktif.
- Menampilkan agenda terdekat.
- Menampilkan potensi desa unggulan.
- Menampilkan statistik ringkas yang dapat diatur admin.
- Menampilkan kontak dan tautan media sosial.
- Menyesuaikan tampilan dengan ukuran layar.

### Kriteria Penerimaan

- Beranda dapat dibuka tanpa login.
- Konten yang tampil berasal dari data aktif atau terbit.
- Konten terbaru diurutkan berdasarkan tanggal publikasi.
- Tampilan tidak melebar keluar layar pada telepon seluler.

---

## 9.2 Profil Desa

Admin dapat mengelola:

- Sejarah desa.
- Visi.
- Misi.
- Kondisi geografis.
- Informasi demografi.
- Foto profil desa.
- Struktur organisasi.

### Kriteria Penerimaan

- Admin dapat mengubah isi halaman dari dashboard.
- Perubahan yang disimpan tampil pada halaman publik.
- Konten mendukung teks terformat dan gambar.

---

## 9.3 Berita

Admin dapat:

- Menambah berita.
- Mengubah berita.
- Menghapus berita.
- Menyimpan sebagai draft.
- Menerbitkan berita.
- Menjadwalkan tanggal publikasi.
- Mengunggah gambar utama.
- Menentukan kategori.
- Menentukan ringkasan.
- Menentukan slug.
- Menambahkan isi berita.
- Menonaktifkan berita.

Masyarakat dapat:

- Melihat daftar berita.
- Membuka detail berita.
- Melihat tanggal publikasi.
- Melihat gambar utama.
- Mencari berita.
- Membuka halaman berita berikutnya melalui pagination.

### Kriteria Penerimaan

- Berita draft tidak tampil untuk publik.
- Berita terbit tampil berdasarkan tanggal publikasi.
- Slug berita unik.
- Gambar memiliki nilai alternatif.
- Daftar berita menggunakan pagination.

---

## 9.4 Pengumuman

Admin dapat:

- Menambah pengumuman.
- Menentukan tanggal mulai.
- Menentukan tanggal berakhir.
- Mengaktifkan atau menonaktifkan pengumuman.
- Menambahkan lampiran opsional.

Masyarakat dapat:

- Melihat pengumuman aktif.
- Membuka detail pengumuman.
- Mengunduh lampiran.

### Kriteria Penerimaan

- Pengumuman kedaluwarsa tidak tampil sebagai pengumuman aktif.
- Admin dapat mengaktifkan kembali pengumuman.
- Lampiran dapat diunduh apabila tersedia.

---

## 9.5 Agenda

Admin dapat:

- Menambah agenda.
- Menentukan tanggal dan waktu.
- Menentukan lokasi.
- Menambahkan deskripsi.
- Menentukan status agenda.
- Menambahkan gambar opsional.

Masyarakat dapat:

- Melihat agenda mendatang.
- Melihat agenda yang telah selesai.
- Melihat detail lokasi dan waktu.

### Kriteria Penerimaan

- Agenda mendatang diurutkan dari tanggal terdekat.
- Agenda lama dapat tetap diakses sebagai arsip.
- Tanggal dan waktu tampil dalam format Indonesia.

---

## 9.6 Perangkat Desa

Admin dapat:

- Menambah data perangkat.
- Mengubah nama.
- Mengubah jabatan.
- Mengunggah foto.
- Menentukan urutan tampil.
- Mengaktifkan atau menonaktifkan data.

Masyarakat dapat:

- Melihat nama, jabatan, dan foto perangkat desa.

### Kriteria Penerimaan

- Urutan perangkat mengikuti nomor urut dari admin.
- Data nonaktif tidak tampil untuk publik.
- Foto default ditampilkan jika foto belum tersedia.

---

## 9.7 Potensi Desa

Admin dapat:

- Menambah potensi desa.
- Memilih kategori.
- Menambahkan deskripsi.
- Mengunggah gambar.
- Menambahkan alamat atau lokasi.
- Menambahkan kontak.
- Menandai sebagai unggulan.

Masyarakat dapat:

- Melihat daftar potensi.
- Memfilter berdasarkan kategori.
- Membuka detail potensi.

### Kriteria Penerimaan

- Potensi unggulan dapat ditampilkan pada beranda.
- Kategori dapat dikelola.
- Gambar dioptimalkan untuk web.

---

## 9.8 Galeri

Admin dapat:

- Membuat album.
- Mengunggah beberapa foto.
- Menentukan judul.
- Menentukan tanggal kegiatan.
- Menambahkan deskripsi.
- Menonaktifkan album.

Masyarakat dapat:

- Melihat daftar album.
- Membuka foto dalam tampilan galeri.

### Kriteria Penerimaan

- Foto ditampilkan dalam ukuran thumbnail.
- Foto ukuran penuh dimuat saat dibuka.
- Album nonaktif tidak tampil.

---

## 9.9 Dokumen Publik

Admin dapat:

- Mengunggah dokumen.
- Menentukan judul.
- Menentukan kategori.
- Menentukan tanggal publikasi.
- Menambahkan deskripsi.
- Mengaktifkan atau menonaktifkan dokumen.

Masyarakat dapat:

- Melihat daftar dokumen.
- Mencari dokumen.
- Memfilter kategori.
- Mengunduh dokumen.

### Format Awal yang Didukung

- PDF.
- DOC/DOCX.
- XLS/XLSX.

### Kriteria Penerimaan

- Sistem memvalidasi jenis file.
- Sistem membatasi ukuran file.
- Dokumen nonaktif tidak dapat ditemukan dari halaman publik.
- Nama file yang disimpan tidak menimpa file lain.

---

## 9.10 Kontak dan Lokasi

Admin dapat mengatur:

- Alamat kantor desa.
- Nomor telepon.
- Email.
- Jam pelayanan.
- Tautan Google Maps.
- Tautan media sosial.

Masyarakat dapat:

- Melihat informasi kontak.
- Membuka lokasi melalui tautan peta.
- Menghubungi desa melalui nomor atau email yang tersedia.

---

## 9.11 Pesan atau Aspirasi Masyarakat

Masyarakat dapat mengirim:

- Nama.
- Nomor telepon atau email.
- Subjek.
- Isi pesan.
- Persetujuan penggunaan data untuk keperluan tindak lanjut.

Admin dapat:

- Melihat daftar pesan.
- Membuka detail.
- Mengubah status menjadi baru, diproses, atau selesai.
- Menghapus spam.
- Menambahkan catatan internal.

### Kriteria Penerimaan

- Semua kolom wajib divalidasi.
- Formulir memiliki perlindungan spam dasar.
- Pesan tidak tampil untuk publik.
- Admin dapat memfilter berdasarkan status.

---

## 9.12 Autentikasi Admin

Sistem harus:

- Menyediakan halaman login.
- Memvalidasi email dan kata sandi.
- Menyimpan kata sandi dalam bentuk hash.
- Membatasi akses dashboard bagi pengguna yang belum login.
- Menyediakan logout.
- Menggunakan sesi login.
- Memiliki pembatasan percobaan login.
- Mendukung reset kata sandi apabila konfigurasi email tersedia.

### Kriteria Penerimaan

- Pengunjung tanpa sesi tidak dapat membuka dashboard.
- Kata sandi tidak tersimpan sebagai teks biasa.
- Pengguna diarahkan ke login saat mengakses URL admin tanpa autentikasi.

---

## 9.13 Dashboard Admin

Dashboard menampilkan ringkasan:

- Jumlah berita.
- Jumlah pengumuman aktif.
- Jumlah agenda.
- Jumlah dokumen.
- Jumlah pesan baru.
- Konten terbaru.
- Tombol cepat untuk menambah konten.

Dashboard tidak harus memiliki grafik kompleks pada versi awal.

---

## 9.14 Pengaturan Website

Admin atau superadmin dapat mengubah:

- Nama desa.
- Logo.
- Favicon.
- Nama kecamatan.
- Nama kabupaten.
- Alamat.
- Nomor telepon.
- Email.
- Media sosial.
- Gambar beranda.
- Sambutan kepala desa.
- Teks footer.
- Tautan peta.
- Statistik ringkas.

---

## 10. User Stories

### Masyarakat

- Sebagai masyarakat, saya ingin membaca pengumuman agar mengetahui informasi resmi terbaru.
- Sebagai masyarakat, saya ingin membuka website melalui telepon seluler agar tidak memerlukan komputer.
- Sebagai masyarakat, saya ingin mengunduh dokumen agar dapat menggunakannya untuk keperluan administrasi.
- Sebagai masyarakat, saya ingin melihat kontak desa agar dapat menghubungi petugas.
- Sebagai masyarakat, saya ingin melihat agenda agar mengetahui kegiatan desa.
- Sebagai masyarakat, saya ingin mengirim pesan agar aspirasi dapat diterima oleh desa.

### Admin

- Sebagai admin, saya ingin login melalui browser agar dapat mengelola website dari perangkat mana pun.
- Sebagai admin, saya ingin menambah berita tanpa mengubah kode.
- Sebagai admin, saya ingin menyimpan berita sebagai draft sebelum diterbitkan.
- Sebagai admin, saya ingin mengunggah dokumen agar masyarakat dapat mengunduhnya.
- Sebagai admin, saya ingin mengatur urutan perangkat desa.
- Sebagai admin, saya ingin membaca pesan masyarakat.
- Sebagai admin, saya ingin mengganti logo dan kontak tanpa meminta bantuan programmer.

### Superadmin

- Sebagai superadmin, saya ingin membuat akun admin lain.
- Sebagai superadmin, saya ingin menonaktifkan akun yang sudah tidak digunakan.
- Sebagai superadmin, saya ingin mengatur hak akses admin.

---

## 11. Model Data Awal

### 11.1 users

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama pengguna |
| email | string | Email unik |
| password | string | Kata sandi hash |
| role | enum/string | superadmin/admin |
| is_active | boolean | Status akun |
| last_login_at | datetime nullable | Login terakhir |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.2 posts

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| title | string | Judul |
| slug | string unique | URL berita |
| excerpt | text nullable | Ringkasan |
| content | longtext | Isi |
| featured_image | string nullable | Gambar utama |
| category_id | bigint nullable | Kategori |
| status | enum/string | draft/published/archived |
| published_at | datetime nullable | Waktu terbit |
| author_id | bigint | Pembuat |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.3 announcements

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| title | string | Judul |
| slug | string unique | URL |
| content | longtext | Isi |
| attachment | string nullable | Lampiran |
| start_date | date nullable | Mulai aktif |
| end_date | date nullable | Selesai aktif |
| is_active | boolean | Status |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.4 agendas

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| title | string | Judul |
| slug | string unique | URL |
| description | longtext | Deskripsi |
| location | string nullable | Lokasi |
| start_at | datetime | Mulai |
| end_at | datetime nullable | Selesai |
| image | string nullable | Gambar |
| status | string | scheduled/completed/cancelled |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.5 officials

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama |
| position | string | Jabatan |
| photo | string nullable | Foto |
| biography | text nullable | Profil singkat |
| sort_order | integer | Urutan |
| is_active | boolean | Status |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.6 village_potentials

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama potensi |
| slug | string unique | URL |
| category | string | Kategori |
| description | longtext | Deskripsi |
| image | string nullable | Gambar |
| address | text nullable | Alamat |
| contact | string nullable | Kontak |
| is_featured | boolean | Unggulan |
| is_active | boolean | Status |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.7 galleries

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| title | string | Judul album |
| slug | string unique | URL |
| description | text nullable | Deskripsi |
| event_date | date nullable | Tanggal |
| is_active | boolean | Status |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.8 gallery_images

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| gallery_id | bigint | Relasi album |
| image_path | string | Lokasi gambar |
| caption | string nullable | Keterangan |
| sort_order | integer | Urutan |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.9 documents

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| title | string | Judul |
| category | string | Kategori |
| description | text nullable | Deskripsi |
| file_path | string | Lokasi file |
| original_filename | string | Nama asli |
| file_size | bigint | Ukuran |
| published_at | datetime nullable | Waktu publikasi |
| is_active | boolean | Status |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### 11.10 messages

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama pengirim |
| contact | string | Nomor/email |
| subject | string | Subjek |
| message | longtext | Isi |
| status | string | new/in_progress/resolved/spam |
| internal_note | text nullable | Catatan admin |
| created_at | timestamp | Waktu diterima |
| updated_at | timestamp | Waktu diperbarui |

### 11.11 settings

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| key | string unique | Nama pengaturan |
| value | longtext nullable | Nilai |
| type | string | text/image/json/boolean |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

---

## 12. Kebutuhan Nonfungsional

## 12.1 Performa

- Halaman publik utama ditargetkan dapat dimuat kurang dari 3 detik pada koneksi normal.
- Ukuran gambar harus dioptimalkan.
- Gambar disarankan menggunakan WebP.
- Daftar berita, dokumen, dan galeri harus menggunakan pagination.
- JavaScript pihak ketiga dibatasi.
- Font eksternal dibatasi maksimal satu keluarga atau menggunakan system font.
- Cache digunakan untuk data yang jarang berubah.

## 12.2 Responsivitas

Website harus berfungsi pada:

- Telepon seluler dengan lebar layar mulai sekitar 320 px.
- Tablet.
- Laptop.
- Komputer desktop.

Tidak boleh terdapat:

- Teks keluar layar.
- Tombol terlalu kecil untuk disentuh.
- Tabel yang merusak tata letak.
- Gambar yang melebihi kontainer.

## 12.3 Kompatibilitas Browser

Target browser:

- Google Chrome versi modern.
- Microsoft Edge versi modern.
- Mozilla Firefox versi modern.
- Safari versi modern.
- Browser Android berbasis Chromium.

Dukungan untuk Internet Explorer tidak diperlukan, karena umat manusia perlu maju meski perlahan.

## 12.4 Aksesibilitas Dasar

- Gambar memiliki teks alternatif.
- Kontras teks cukup jelas.
- Formulir memiliki label.
- Navigasi dapat digunakan dengan keyboard.
- Judul halaman menggunakan hierarki heading yang benar.
- Tombol memiliki nama yang jelas.
- Kesalahan formulir ditampilkan dekat kolom terkait.

## 12.5 Ketersediaan

- Website ditempatkan pada hosting online.
- Target ketersediaan mengikuti layanan hosting.
- Sistem tidak bergantung pada komputer kantor desa yang selalu menyala.
- Website dapat diakses selama domain, hosting, dan koneksi internet aktif.

## 12.6 Skalabilitas

MVP ditargetkan untuk:

- Satu desa.
- Beberapa akun admin.
- Ratusan hingga ribuan konten.
- Trafik masyarakat skala lokal.

Arsitektur harus tetap memungkinkan migrasi ke VPS jika kebutuhan meningkat.

---

## 13. Keamanan

Sistem harus menerapkan:

- HTTPS.
- Hash kata sandi.
- Validasi input.
- Proteksi CSRF.
- Proteksi XSS melalui escaping output.
- Proteksi SQL injection melalui ORM/query builder.
- Pembatasan percobaan login.
- Pembatasan ukuran file.
- Validasi ekstensi dan MIME file.
- Nama file acak pada penyimpanan.
- Otorisasi berdasarkan peran.
- Logout.
- Session timeout yang wajar.
- Backup rutin.
- Penyembunyian detail error pada mode produksi.
- Penyimpanan konfigurasi rahasia pada file environment.
- Larangan penggunaan kata sandi default setelah serah terima.

### Rekomendasi Kata Sandi

- Minimal 10 karakter.
- Mengandung huruf besar.
- Mengandung huruf kecil.
- Mengandung angka.
- Mengandung simbol.
- Tidak menggunakan nama desa, tanggal lahir, atau `admin123`.

---

## 14. Pengelolaan File

### 14.1 Gambar

- Format: JPG, JPEG, PNG, WebP.
- Batas ukuran awal: 2 MB per gambar.
- Sistem dapat melakukan resize atau kompresi.
- Nama file disimpan secara unik.
- Gambar utama memiliki rasio yang konsisten.

### 14.2 Dokumen

- Format: PDF, DOC, DOCX, XLS, XLSX.
- Batas ukuran awal: 10 MB per file.
- File executable tidak diperbolehkan.
- Dokumen disimpan di lokasi yang dapat diunduh sesuai hak akses.

---

## 15. SEO Dasar

Sistem harus menyediakan:

- Judul halaman dinamis.
- Meta description.
- URL berbasis slug.
- Sitemap XML.
- Robots.txt.
- Open Graph dasar.
- Canonical URL.
- Struktur heading yang benar.
- Teks alternatif gambar.
- Halaman 404.
- Favicon.
- Informasi nama desa, kecamatan, dan kabupaten yang konsisten.

---

## 16. Analitik

MVP dapat menggunakan salah satu pilihan:

- Google Analytics.
- Plausible.
- Analitik bawaan hosting.
- Tidak menggunakan analitik apabila belum diperlukan.

Apabila menggunakan analitik pihak ketiga, kebijakan privasi harus disesuaikan.

---

## 17. Logging

Sistem mencatat:

- Error aplikasi.
- Percobaan login yang gagal.
- Aktivitas penting admin apabila audit log diterapkan.
- Waktu pembuatan dan perubahan data.

Audit log lengkap bersifat opsional untuk MVP, tetapi disarankan untuk aksi:

- Login.
- Membuat konten.
- Mengubah konten.
- Menghapus konten.
- Membuat akun admin.
- Menonaktifkan akun.

---

## 18. Backup dan Pemulihan

### 18.1 Backup

Backup mencakup:

- Database.
- Folder file unggahan.
- File konfigurasi penting.
- Source code pada repository Git.

### 18.2 Jadwal Rekomendasi

- Database: minimal mingguan.
- File unggahan: minimal mingguan.
- Backup sebelum pembaruan sistem.
- Satu salinan backup disimpan di lokasi berbeda.

### 18.3 Uji Pemulihan

Sebelum serah terima:

- Lakukan satu kali simulasi restore database.
- Pastikan file unggahan dapat dipulihkan.
- Dokumentasikan langkah restore.

Backup yang tidak pernah diuji hanyalah koleksi file optimistis.

---

## 19. Lingkungan Pengembangan

### 19.1 Development

Digunakan pada laptop pengembang.

Komponen:

- PHP.
- Composer.
- Laravel.
- SQLite/MySQL.
- Node.js bila diperlukan untuk build aset.
- Git.
- Editor kode.

### 19.2 Production

Digunakan pada hosting.

Komponen:

- PHP sesuai kebutuhan Laravel.
- MySQL/MariaDB.
- Web server.
- SSL.
- Cron jika diperlukan.
- Storage writable.
- Environment production.

### 19.3 Perangkat Desa

Hanya membutuhkan browser dan internet.

---

## 20. Deployment

Tahapan deployment:

1. Menyiapkan domain atau subdomain.
2. Menyiapkan hosting.
3. Mengunggah source code.
4. Mengatur file environment.
5. Membuat database produksi.
6. Menjalankan migrasi.
7. Membuat symbolic link storage jika diperlukan.
8. Mengatur permission folder.
9. Mengaktifkan HTTPS.
10. Membuat akun superadmin.
11. Mengisi data awal desa.
12. Menguji halaman publik.
13. Menguji dashboard admin.
14. Menguji unggah gambar dan dokumen.
15. Menguji backup.

---

## 21. Data Awal Desa Jimbaran

Data berikut menjadi acuan awal untuk pengisian konten dan konfigurasi website.

| Data | Isi | Status |
|---|---|---|
| Nama resmi desa | Desa Jimbaran | Tersedia |
| Logo desa | Belum tersedia | Menyusul |
| Alamat kantor desa | Jl. Jimbaran Tegalpanas No.1, Kluwihan, Jimbaran, Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah 50661 | Tersedia |
| Nomor telepon | Belum tersedia | Menyusul |
| Email | Belum tersedia | Menyusul |
| Jam pelayanan | 08.00–15.00 WIB | Tersedia |
| Nama kepala desa | Krismianto, S.Sos. | Tersedia |
| Foto kepala desa | Belum tersedia | Menyusul |
| Sambutan kepala desa | Belum tersedia | Menyusul |
| Sejarah desa | Belum tersedia | Menyusul |
| Visi dan misi | Belum tersedia | Menyusul |
| Data geografis | Belum tersedia | Menyusul |
| Data demografi yang boleh dipublikasikan | Belum tersedia | Menyusul |
| Daftar potensi desa | Belum tersedia | Menyusul |
| Foto kegiatan | Belum tersedia | Menyusul |
| Dokumen publik | Belum tersedia | Menyusul |
| Warna identitas desa | Belum tersedia | Menyusul |
| Instagram resmi | `@jimbaran_bersahaja` | Tersedia |
| TikTok resmi | `@jimbaranbersahaja` | Tersedia |
| Lokasi Google Maps | [Buka lokasi Balai Desa Jimbaran](https://maps.google.com/maps?vet=10CAAQoqAOahcKEwjgueXo4oOWAxUAAAAAHQAAAAAQEw..i&fvr=1&pvq=Cg0vZy8xMWJ4NXBnZHZ2IhkKE2JhbGFpIGRlc2EgamltYmFyYW4QAhgD&lqi=ChpiYWxhaSBkZXNhIGppbWJhcmFuIGFsYW1hdCICSAFI2ubc2vCqgIAIWiMQABABEAIYARgCIhNiYWxhaSBkZXNhIGppbWJhcmFuMgJpZJIBF2xvY2FsX2dvdmVybm1lbnRfb2ZmaWNl&cs=1&um=1&ie=UTF-8&fb=1&gl=id&sa=X&ftid=0x2e7086da8dc45653:0x7d067a01023202d0) | Tersedia |

### 21.1 Struktur Organisasi Desa Jimbaran

Jabatan yang tersedia:

1. Kepala Desa Jimbaran.
2. Sekretaris Desa Jimbaran.
3. Bendahara Desa Jimbaran.
4. Kaur Umum dan Perencanaan.
5. Kasi Pemerintahan.
6. Kasi Pelayanan.
7. Kasi Kesejahteraan.
8. Kepala Dusun Jimbaran.
9. Kepala Dusun Krasak.
10. Kepala Dusun Manggung.
11. Kepala Dusun Blater Lor.
12. Kepala Dusun Blater Kidul.
13. Staf Teknis Desa Jimbaran.

### 21.2 Daftar Perangkat Desa Jimbaran

| Jabatan | Nama |
|---|---|
| Kepala Desa | Krismianto, S.Sos. |
| Sekretaris Desa | Samudi |
| Bendahara Desa | Paryanto |
| Kaur Umum dan Perencanaan | Darmadi |
| Kasi Pemerintahan | Alip Dwi |
| Kasi Pelayanan | Arrief Nasikhun |
| Kasi Kesejahteraan | Ngateman |
| Kepala Dusun Jimbaran | Fitria Afri |
| Kepala Dusun Krasak | Agus Purwoko |
| Kepala Dusun Manggung | Nur Cholisin |
| Kepala Dusun Blater Lor | Asrofi |
| Kepala Dusun Blater Kidul | Suliman |
| Staf Teknis | Rosida Awalia |
| Staf Teknis | Anni Rosidah |

Nama dan gelar pada tabel harus diverifikasi kembali kepada pemerintah desa sebelum dipublikasikan, terutama konsistensi penulisan gelar, nama lengkap, dan nomenklatur jabatan resmi.

### 21.3 Struktur Folder Aset

Aset yang diunggah melalui dashboard admin disimpan pada folder Laravel berikut:

```text
storage/app/public/desa-jimbaran/
├── identitas/
│   ├── logo/
│   └── favicon/
├── profil/
│   ├── kepala-desa/
│   └── struktur-organisasi/
├── perangkat-desa/
├── kegiatan/
├── galeri/
├── potensi-desa/
└── dokumen-publik/
```

Folder tersebut dipublikasikan menggunakan symbolic link Laravel:

```bash
php artisan storage:link
```

URL publik aset akan mengikuti pola:

```text
/storage/desa-jimbaran/{kategori}/{nama-file}
```

Contoh:

```text
/storage/desa-jimbaran/identitas/logo/logo-desa-jimbaran.webp
/storage/desa-jimbaran/profil/kepala-desa/krismianto.webp
/storage/desa-jimbaran/perangkat-desa/samudi.webp
```

### 21.4 Aturan Penamaan File

Gunakan aturan berikut:

- Gunakan huruf kecil.
- Gunakan tanda hubung sebagai pemisah.
- Hindari spasi.
- Hindari karakter khusus.
- Gunakan nama yang menjelaskan isi file.
- Gunakan format WebP untuk gambar apabila memungkinkan.
- Jangan menggunakan nama seperti `IMG_001.jpg` atau `foto-baru-final-fix.jpg`.

Contoh nama yang benar:

```text
logo-desa-jimbaran.webp
kepala-desa-krismianto.webp
sekretaris-desa-samudi.webp
kegiatan-musrenbang-2026-01.webp
struktur-organisasi-desa-jimbaran.pdf
```

### 21.5 Ketentuan Unggahan

- Logo disarankan menggunakan PNG transparan atau SVG yang telah diverifikasi aman.
- Foto profil disarankan memiliki rasio 1:1 atau 3:4.
- Foto kegiatan disarankan memiliki rasio 16:9.
- Gambar maksimal 2 MB.
- Dokumen maksimal 10 MB.
- Nama file pada server dibuat unik oleh aplikasi.
- File asli tetap dapat disimpan di folder arsip terpisah milik pemerintah desa.
- Folder penyimpanan tidak perlu dibuat atau dikelola manual oleh admin karena aplikasi akan membuatnya saat unggahan pertama.
## 22. Desain Antarmuka

### 22.1 Prinsip Desain

- Sederhana.
- Resmi.
- Mudah dibaca.
- Ramah telepon seluler.
- Tidak menggunakan animasi berlebihan.
- Warna mengikuti identitas desa.
- Navigasi konsisten.
- Tombol utama mudah ditemukan.
- Informasi terbaru mendapat prioritas.

### 22.2 Halaman Admin

- Formulir menggunakan label yang jelas.
- Tabel menyediakan pencarian dan filter.
- Aksi hapus menggunakan konfirmasi.
- Kolom wajib ditandai.
- Pesan sukses dan gagal ditampilkan.
- Admin dapat melihat preview gambar.
- Editor konten menggunakan WYSIWYG yang sederhana.

---

## 23. Alur Utama

### 23.1 Admin Menerbitkan Berita

```text
Admin membuka /admin
→ Login
→ Memilih menu Berita
→ Menekan Tambah Berita
→ Mengisi judul, ringkasan, isi, kategori, dan gambar
→ Memilih status Published
→ Menentukan tanggal publikasi
→ Menyimpan
→ Berita tampil pada halaman publik
```

### 23.2 Admin Mengunggah Dokumen

```text
Admin login
→ Memilih menu Dokumen
→ Menekan Tambah Dokumen
→ Mengisi judul dan kategori
→ Memilih file
→ Menyimpan
→ Dokumen tampil pada halaman publik
```

### 23.3 Masyarakat Mengirim Pesan

```text
Masyarakat membuka halaman Kontak
→ Mengisi formulir
→ Menyetujui penggunaan data
→ Menekan Kirim
→ Sistem memvalidasi data
→ Pesan tersimpan
→ Admin melihat pesan berstatus Baru
```

---

## 24. Aturan Bisnis

- Hanya konten berstatus aktif atau published yang tampil untuk publik.
- Berita draft hanya dapat dilihat admin.
- Slug harus unik.
- Pengumuman dapat memiliki masa aktif.
- Agenda selesai tetap dapat disimpan sebagai arsip.
- Dokumen nonaktif tidak tampil di daftar publik.
- Akun admin nonaktif tidak dapat login.
- Superadmin tidak boleh menghapus akun superadmin terakhir.
- Penghapusan konten penting sebaiknya menggunakan soft delete.
- File lama yang tidak terpakai harus dapat dibersihkan secara aman.
- Pesan masyarakat tidak boleh ditampilkan ke publik.
- Data pribadi masyarakat tidak digunakan selain untuk tindak lanjut.

---

## 25. Kriteria Penerimaan MVP

MVP dapat dinyatakan selesai apabila:

### Halaman Publik

- [ ] Beranda dapat dibuka.
- [ ] Profil desa dapat dibuka.
- [ ] Daftar berita dan detail berita berfungsi.
- [ ] Pengumuman aktif dapat dibuka.
- [ ] Agenda dapat dilihat.
- [ ] Perangkat desa dapat dilihat.
- [ ] Potensi desa dapat dilihat.
- [ ] Galeri dapat dibuka.
- [ ] Dokumen dapat diunduh.
- [ ] Kontak dan peta dapat diakses.
- [ ] Formulir pesan dapat dikirim.
- [ ] Tampilan responsif pada telepon seluler.

### Dashboard Admin

- [ ] Admin dapat login dan logout.
- [ ] Admin dapat mengelola berita.
- [ ] Admin dapat mengelola pengumuman.
- [ ] Admin dapat mengelola agenda.
- [ ] Admin dapat mengelola perangkat desa.
- [ ] Admin dapat mengelola potensi.
- [ ] Admin dapat mengelola galeri.
- [ ] Admin dapat mengelola dokumen.
- [ ] Admin dapat membaca pesan.
- [ ] Admin dapat mengubah pengaturan website.
- [ ] Superadmin dapat mengelola akun admin.

### Teknis

- [ ] Website menggunakan HTTPS.
- [ ] File unggahan tervalidasi.
- [ ] Database produksi berjalan.
- [ ] Error detail tidak tampil ke publik.
- [ ] Backup berhasil dibuat.
- [ ] Restore pernah diuji.
- [ ] Source code tersimpan di repository.
- [ ] Dokumentasi instalasi tersedia.
- [ ] Panduan admin tersedia.

---

## 26. Pengujian

### 26.1 Pengujian Fungsional

- Login benar dan salah.
- Membuat, mengubah, dan menghapus konten.
- Draft dan published.
- Masa aktif pengumuman.
- Urutan perangkat.
- Unggah file valid dan tidak valid.
- Batas ukuran file.
- Pengiriman pesan.
- Filter dan pencarian.
- Pagination.
- Hak akses admin.

### 26.2 Pengujian Perangkat

Minimal diuji pada:

- Telepon Android.
- Laptop Windows.
- Chrome.
- Edge.
- Firefox jika tersedia.

### 26.3 Pengujian Keamanan Dasar

- Akses dashboard tanpa login.
- Percobaan input script.
- Percobaan unggah file terlarang.
- Percobaan URL admin oleh masyarakat.
- Percobaan login berulang.
- Pemeriksaan konfigurasi production.

---

## 27. Dokumentasi Serah Terima

Dokumen yang harus diberikan:

1. Alamat website publik.
2. Alamat dashboard admin.
3. Akun superadmin awal.
4. Panduan login.
5. Panduan menambah berita.
6. Panduan mengunggah dokumen.
7. Panduan mengganti informasi desa.
8. Panduan mengelola perangkat desa.
9. Panduan mengganti kata sandi.
10. Panduan backup.
11. Panduan restore.
12. Informasi domain dan hosting.
13. Repository source code.
14. File environment contoh tanpa rahasia.
15. Kontak penanggung jawab teknis selama masa serah terima.

Kata sandi tidak ditulis pada dokumen publik dan harus diserahkan melalui media yang aman.

---

## 28. Pelatihan Admin

Pelatihan minimal mencakup:

- Cara membuka halaman admin.
- Cara login dan logout.
- Cara mengganti kata sandi.
- Cara membuat berita.
- Cara mengunggah gambar.
- Cara mengunggah dokumen.
- Cara mengubah data perangkat.
- Cara membaca pesan masyarakat.
- Cara mengaktifkan atau menonaktifkan konten.
- Cara melaporkan kendala.
- Cara melakukan backup sederhana jika tersedia pada panel hosting.

Durasi pelatihan yang disarankan: 60–90 menit.

---

## 29. Pemeliharaan

Setelah serah terima, pihak desa perlu menentukan:

- Penanggung jawab konten.
- Penanggung jawab akun admin.
- Penanggung jawab pembayaran domain.
- Penanggung jawab pembayaran hosting.
- Jadwal backup.
- Prosedur pergantian admin.
- Prosedur ketika akun lupa kata sandi.
- Prosedur pembaruan framework dan keamanan.

Proyek KKN tidak boleh bergantung selamanya pada mahasiswa yang kelak sudah sibuk mencari pekerjaan, mengerjakan skripsi, atau menghindari grup WhatsApp desa.

---

## 30. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Admin lupa kata sandi | Tidak dapat mengelola website | Sediakan reset dan akun superadmin cadangan |
| Domain/hosting tidak diperpanjang | Website tidak dapat diakses | Catat tanggal perpanjangan dan penanggung jawab |
| Gambar terlalu besar | Website lambat | Kompresi dan batas ukuran |
| File berbahaya diunggah | Risiko keamanan | Validasi MIME, ekstensi, dan ukuran |
| Admin menghapus konten | Kehilangan data | Soft delete dan backup |
| Tidak ada admin aktif | Konten tidak terbarui | Minimal dua admin |
| Password dibagikan | Akses tidak terkendali | Akun terpisah per admin |
| Plugin/library tidak diperbarui | Kerentanan keamanan | Jadwal pemeliharaan |
| Data desa belum lengkap | Konten kosong | Gunakan daftar kebutuhan data dan placeholder |
| Internet desa lambat | Sulit mengelola konten | Dashboard ringan dan gambar terkompresi |
| Mahasiswa tidak lagi tersedia | Sistem terbengkalai | Dokumentasi dan pelatihan serah terima |

---

## 31. Tahapan Pengerjaan

### Tahap 1: Analisis

- Menentukan nama desa.
- Mengumpulkan kebutuhan.
- Menentukan menu.
- Mengumpulkan data awal.
- Menentukan domain dan hosting.

### Tahap 2: Desain

- Membuat wireframe.
- Menentukan warna.
- Menentukan struktur navigasi.
- Menentukan model database.

### Tahap 3: Pengembangan Dasar

- Menyiapkan proyek Laravel.
- Menyiapkan database.
- Menyiapkan autentikasi.
- Menyiapkan Filament.
- Membuat layout publik.

### Tahap 4: Pengembangan Modul

- Berita.
- Pengumuman.
- Agenda.
- Perangkat.
- Potensi.
- Galeri.
- Dokumen.
- Pesan.
- Pengaturan.

### Tahap 5: Pengujian

- Pengujian fitur.
- Pengujian perangkat.
- Pengujian keamanan dasar.
- Perbaikan bug.

### Tahap 6: Deployment

- Menyiapkan hosting.
- Mengunggah aplikasi.
- Mengatur domain dan SSL.
- Mengisi data awal.

### Tahap 7: Serah Terima

- Pelatihan admin.
- Penyerahan akun.
- Penyerahan dokumentasi.
- Penyerahan repository.
- Penyerahan backup awal.

---

## 32. Prioritas Pengembangan

### Must Have

- Login admin.
- Berita.
- Pengumuman.
- Profil desa.
- Perangkat desa.
- Dokumen.
- Pengaturan website.
- Tampilan responsif.
- Deployment online.
- HTTPS.

### Should Have

- Agenda.
- Galeri.
- Potensi desa.
- Pesan masyarakat.
- Pencarian.
- SEO dasar.
- Backup otomatis.

### Could Have

- Statistik kunjungan.
- Audit log.
- Multi-role editor.
- Share ke media sosial.
- PWA atau Add to Home Screen.
- Notifikasi email.
- Jadwal publikasi otomatis.

### Won't Have pada MVP

- Aplikasi mobile native.
- Layanan surat online kompleks.
- Sistem pembayaran.
- Integrasi data penduduk.
- Chat real-time.
- Microservices.
- AI chatbot, karena tidak semua situs perlu diberi kecerdasan buatan hanya agar terlihat modern.

---

## 33. Keputusan Teknis yang Dikunci

- Framework backend: Laravel.
- Halaman publik: Blade.
- Dashboard admin: Filament.
- CSS framework: Bootstrap.
- Database produksi: MySQL/MariaDB.
- Hosting: online.
- Masyarakat tidak perlu akun.
- Admin mengakses melalui browser.
- Tidak ada instalasi aplikasi pada komputer desa.
- Tidak menggunakan frontend SPA untuk MVP.
- Tidak membuat aplikasi Android.
- Tidak membuat API terpisah kecuali dibutuhkan di masa depan.
- Gambar dioptimalkan.
- Konten memiliki status aktif/draft/published sesuai modul.

---

## 34. Pertanyaan yang Perlu Diputuskan Sebelum Implementasi

- Apa nama resmi desa?
- Apakah desa sudah memiliki domain?
- Siapa yang membayar perpanjangan domain dan hosting?
- Siapa admin utama?
- Apakah terdapat logo resmi?
- Warna identitas apa yang digunakan?
- Apakah formulir aspirasi diperlukan pada MVP?
- Apakah dokumen tertentu harus dibatasi?
- Apakah berita memerlukan kategori?
- Apakah data statistik penduduk boleh ditampilkan?
- Apakah website menggunakan bahasa Indonesia saja?
- Apakah diperlukan tautan ke media sosial resmi?
- Apakah desa ingin menggunakan email domain sendiri?
- Berapa maksimal ukuran file yang diizinkan?
- Apakah backup akan dilakukan dari panel hosting atau aplikasi?

---

## 35. Definisi Selesai

Sebuah fitur dinyatakan selesai apabila:

- Telah dikembangkan.
- Telah diuji.
- Tidak memiliki bug kritis.
- Responsif.
- Memiliki validasi.
- Memiliki pesan sukses atau gagal.
- Hak akses telah diperiksa.
- Dokumentasi pengguna telah diperbarui.
- Dapat dijalankan pada server produksi.
- Disetujui oleh perwakilan desa atau tim KKN.

---

## 36. Persetujuan

| Pihak | Nama | Tanggal | Tanda Tangan |
|---|---|---|---|
| Perwakilan Pemerintah Desa |  |  |  |
| Koordinator KKN |  |  |  |
| Pengembang |  |  |  |

---

## 37. Catatan Akhir

PRD ini menjadi acuan utama pengembangan Website Informasi Desa `Jimbaran`. Perubahan fitur setelah persetujuan harus dicatat agar ruang lingkup proyek tetap terkendali.

Karena proyek bersifat nonkomersial dan dikerjakan dalam kegiatan KKN, prioritas utama adalah menghasilkan sistem yang:

- Stabil.
- Mudah digunakan.
- Mudah diserahkan.
- Murah dioperasikan.
- Tidak bergantung pada satu pengembang.
- Tidak memuat fitur yang belum memiliki pengguna, pengelola, atau anggaran.

Dokumen ini dapat diperbarui menjadi versi berikutnya apabila terdapat perubahan kebutuhan.
