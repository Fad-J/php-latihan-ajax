# 🐘 PHP Latihan — Form dengan & tanpa AJAX
 
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?logo=jquery&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/status-complete-brightgreen)
 
> Latihan perbandingan form pendaftaran kursus coding menggunakan **PHP biasa** vs **PHP dengan AJAX (jQuery)** — tugas mata kuliah Pemrograman Web.
 
---
 
## 📌 Tujuan
 
Memahami perbedaan cara kerja form submission antara:
- **Tanpa AJAX** → halaman reload saat submit
- **Dengan AJAX** → data dikirim & diterima tanpa reload halaman
---
 
## 📁 Struktur Project
 
```
PHP-Latihan-AJAX/
├── tanpa-ajax/
│   └── daftar_coding.php       # Form submission biasa (page reload)
├── dengan-ajax/
│   ├── daftarcoding2.php       # Form dengan AJAX (tanpa reload)
│   └── backendcoding.php       # Handler backend untuk AJAX request
└── README.md
```
 
---
 
## ⚖️ Perbandingan
 
| Fitur | Tanpa AJAX | Dengan AJAX |
|---|---|---|
| Page Reload saat Submit | ✅ Ya | ❌ Tidak |
| Library Tambahan | ❌ Tidak | ✅ jQuery |
| File Backend Terpisah | ❌ Tidak (1 file) | ✅ Ya (`backendcoding.php`) |
| User Experience | Biasa | Lebih Smooth |
| Kompleksitas Kode | Sederhana | Lebih Kompleks |
 
---
 
## 📝 Fitur Form
 
Form pendaftaran kursus coding berisi:
- **Nama** — Input teks
- **Nomor Telepon** — Input angka (12 digit)
- **Email** — Input email
- **Password** — Pola: 3 angka + spasi + 4 huruf (contoh: `123 ABCD`)
- **Tanggal Lahir** — Date picker
- **Jenis Kelamin** — Radio button
- **Kursus yang diikuti** — Checkbox (HTML, CSS, JavaScript, PHP)
- **Tingkat Pendidikan** — Dropdown (Beginner / Intermediate / Advanced)
- **Upload CV** — File input
- **Komentar & Saran** — Textarea
---
 
## 💰 Kalkulasi Biaya Kursus
 
| Level | Biaya per Kursus |
|---|---|
| Beginner | Rp 500.000 |
| Intermediate | Rp 1.000.000 |
| Advanced | Rp 1.500.000 |
 
> Total biaya = jumlah kursus yang dipilih × biaya per level
 
---
 
## 🛠️ Teknologi
 
| Teknologi | Kegunaan |
|---|---|
| PHP | Logika backend & kalkulasi biaya |
| HTML5 | Struktur form |
| Bootstrap 5.3.8 | Styling & komponen UI |
| jQuery 4.0.0 | AJAX request (versi dengan AJAX) |
 
---
 
## 🚀 Cara Menjalankan
 
Project ini membutuhkan server PHP (tidak bisa dibuka langsung di browser).
 
1. Install **XAMPP** / **LARAGON** / **WAMP**
2. Letakkan folder project di:
   ```
   xampp/htdocs/PHP-Latihan-AJAX/
   ```
3. Jalankan Apache dari XAMPP Control Panel
4. Akses di browser:
   ```
   http://localhost/PHP-Latihan-AJAX/tanpa-ajax/daftar_coding.php
   http://localhost/PHP-Latihan-AJAX/dengan-ajax/daftarcoding2.php
   ```
 
---
 
## 👨‍💻 Developer
 
Dibuat oleh **[Fad-J](https://github.com/Fad-J)**  
Mata Kuliah: Pemrograman Web — UHAMKA
