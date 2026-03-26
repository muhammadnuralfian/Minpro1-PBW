# 🌐 Website Portfolio

## 👤 Identitas

- Nama: Muhammad Nur Alfian  
- Jurusan: Sistem Informasi  
- Universitas: Universitas Mulawarman  

---

## 📌 Deskripsi Project

Website ini merupakan project portfolio berbasis HTML dan CSS dengan tambahan Bootstrap 5 dan Vue JS.  
Website bersifat statis dan digunakan untuk menampilkan informasi pribadi, pengalaman, pendidikan, serta sertifikat.

---

## 🏠 Fitur yang Tersedia

- Section Home (Hero Section)
- Section About Me
- Section Pengalaman
- Section Studi
- Section Certificates
- Responsive Navbar
- Layout Responsive

---

## 📄 Detail Setiap Section

### 1️⃣ Home (Hero Section)

Berisi:
- Nama lengkap
- Deskripsi singkat
- Foto profil
- Tampilan desain modern dengan efek visual

---

### 2️⃣ About Me

Berisi:
- Deskripsi diri
- Keahlian & Kompetensi:
  - Komunikasi
  - Manajemen Waktu
  - Analisis dan Pemecahan Masalah
- Informasi kontak

---

### 3️⃣ Pengalaman

Menampilkan pengalaman organisasi dan kegiatan dalam bentuk timeline.

---

### 4️⃣ Studi

Menampilkan riwayat pendidikan secara terstruktur.

---

### 5️⃣ Certificates

Menampilkan daftar sertifikat dalam bentuk:
- Gambar sertifikat
- Judul sertifikat
- Instansi penerbit
- Tanggal kegiatan
- Nomor sertifikat

---

## 🛠 Teknologi yang Digunakan

- HTML5
- CSS3
- Bootstrap 5
- Vue JS (CDN)

## 🧩 Penjelasan Code Setiap Section

### 🔹 1. Navbar

```html
<nav class="navbar navbar-expand-lg navbar-dark fixed-top nav-glass">
```

Navbar dibuat menggunakan Bootstrap 5. Class navbar-expand-lg membuat navbar responsive, fixed-top membuatnya tetap berada di atas saat scroll, dan link seperti href="#about" digunakan untuk navigasi antar section. Navbar mempermudah pengguna berpindah ke Home, About, Pengalaman, dan Certificates.

🔹 2. Home (Hero Section)

<section class="panel panel-hero" id="home">
<h2 class="hero-name">{{ name }}</h2>
<p class="lead">{{ description }}</p>

Section ini menampilkan identitas utama website. Data {{ name }} dan {{ description }} diambil dari Vue (data() pada script). Layout menggunakan CSS Grid agar terbagi menjadi dua kolom (teks dan foto). Bagian ini berfungsi sebagai tampilan awal yang memperkenalkan pemilik website.

🔹 3. About

<section class="panel panel-about" id="about">
<div v-for="s in skills">
<div class="progress">
  <div class="progress-bar" :style="{ width: s.persen + '%' }"></div>
</div>

Section About menampilkan deskripsi diri dan keahlian. Data keahlian disimpan dalam array skills di Vue, lalu ditampilkan menggunakan v-for. Progress bar menggunakan komponen Bootstrap. Bagian ini menunjukkan kompetensi secara visual dan dinamis.

🔹 4. Pengalaman

<section class="panel panel-timeline" id="timeline">
<div class="t-item" v-for="e in experiences">

Data pengalaman disimpan dalam array experiences di Vue dan ditampilkan menggunakan v-for. Layout dibuat menyerupai timeline dengan bantuan CSS. Section ini menampilkan riwayat organisasi dan kegiatan secara terstruktur.

🔹 5. Studi

studies: [
  { year: "2024 – Sekarang", title: "Universitas Mulawarman" }
]

Data pendidikan disimpan dalam array studies dan ditampilkan dengan metode yang sama seperti pengalaman. Bagian ini berfungsi untuk menampilkan latar belakang pendidikan secara sistematis.


## ⭐ Nilai Tambah

- Menggunakan Bootstrap 5 untuk sistem grid dan komponen UI.
- Menggunakan Vue JS untuk pengelolaan data statis (interpolation & v-for).
- Website responsif di berbagai ukuran layar.
- Desain modern dengan kombinasi warna dan efek visual.

---

---

## 📷 Tampilan Website


Berikut adalah tampilan utama dari setiap section pada website portfolio:

<img width="1886" height="912" alt="Cuplikan layar 2026-03-01 222412" src="https://github.com/user-attachments/assets/7dc315e9-87e9-41d8-b50e-5773240ecddf" />

### 🔹 1. Home (Hero Section)

Pada tampilan Home, ditampilkan judul besar "Portfolio", nama lengkap, serta deskripsi singkat.  
Bagian ini juga menampilkan foto profil di sisi kanan dengan desain card modern dan efek visual.  
Layout menggunakan sistem dua kolom sehingga terlihat rapi dan profesional.

---

<img width="1885" height="909" alt="Cuplikan layar 2026-03-01 222615" src="https://github.com/user-attachments/assets/dfc4582a-374d-42c0-8ce9-cd0c1c6bbaba" />

### 🔹 2. About

Pada section About, ditampilkan perkenalan diri serta bagian **Keahlian & Kompetensi** dalam bentuk progress bar.  
Progress bar menunjukkan tingkat kemampuan pada:
- Komunikasi
- Manajemen Waktu
- Analisis dan Pemecahan Masalah

Tampilan dibuat bersih dan terstruktur agar mudah dibaca.

---

<img width="1884" height="914" alt="Cuplikan layar 2026-03-01 222659" src="https://github.com/user-attachments/assets/7aba7875-15f5-4ce4-9638-50afb61bc632" />

### 🔹 3. Pengalaman & Studi

Section ini menampilkan pengalaman organisasi dan riwayat pendidikan dalam bentuk timeline.  
Setiap item ditampilkan secara terurut berdasarkan tahun, sehingga memudahkan pembaca memahami perjalanan kegiatan dan pendidikan.

---

<img width="1889" height="912" alt="Cuplikan layar 2026-03-01 222739" src="https://github.com/user-attachments/assets/6e6b9ad2-52df-4241-a2fa-3a5808aac9b0" />

### 🔹 4. Certificates

Section Certificates menampilkan sertifikat dalam bentuk gambar asli beserta detail informasi seperti:
- Judul sertifikat
- Instansi penerbit
- Tanggal kegiatan
- Nomor sertifikat

Layout menggunakan sistem grid agar gambar dan deskripsi tersusun sejajar dan terlihat profesional.
