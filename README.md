<div align="center">

# 💄 Beauty AI Butler — Skincare Consultation & Omnidesk Helpdesk

**Aplikasi Web Konsultasi Skincare, Filter Katalog MySQL, Knowledge Base 4-in-1 & Integrasi AI Lokal (Ollama)**

![PHP](https://img.shields.io/badge/PHP-8.x-4F5B93?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Asia%2FJakarta-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Ollama](https://img.shields.io/badge/Ollama-Local_AI-111827?style=for-the-badge)

</div>

---

## 📌 Tentang Proyek

**Beauty AI Butler** adalah aplikasi konsultasi kecantikan dan layanan pelanggan berbasis **Laravel** yang menggabungkan *fast-path query* katalog **MySQL**, *domain guardrail* di awal alur percakapan, manajemen **Knowledge Base 4-in-1**, serta respons percakapan melalui **Ollama** lokal dengan sinkronisasi zona waktu **Asia/Jakarta (WIB)**.

---

## 🔑 Akun Pengujian (Demo Accounts)

Untuk langsung menguji seluruh fitur pada sisi pelanggan (`/beauty-chat`) maupun panel pengelolaan Knowledge Base 4-in-1 (`/beauty-admin`) setelah menjalankan migrasi dan seeder, silakan masuk menggunakan kredensial berikut:

| Role | Email | Password | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@beautybutler.test` | `password123` | Panel admin (`/beauty-admin`), kelola Produk, Tipe Kulit, Bahan Aktif & FAQ |
| **Pengguna** | `melda@gmail.com` | `password123` | Konsultasi skincare (`/beauty-chat`), rekomendasi budget, cek pesanan & tiket |

> *Pengguna baru juga dapat mendaftarkan akun secara mandiri melalui menu **Register** pada halaman beranda.*

---

## ✨ Fitur Utama

1. **💬 Konsultasi & Deteksi Profil Kulit (`/beauty-chat`)**
   * Mendeteksi tipe kulit, keluhan, dan alergi dari percakapan lalu menyimpannya ke profil pengguna.
2. **🛍️ Rekomendasi Produk Berbasis Budget & Alergi**
   * Memfilter produk dari database MySQL sesuai batas anggaran dan menghindari bahan alergi yang tercatat.
3. **🧪 Kamus Bahan Aktif & Edukasi Skincare**
   * Menjawab pertanyaan fungsi bahan aktif, keamanan untuk ibu hamil, serta urutan pemakaian harian.
4. **🎫 Layanan Pesanan, Tiket & Domain Guardrail**
   * Cek/kelola status pesanan, buat tiket keluhan, serta menolak pertanyaan di luar konteks skincare secara sopan.
5. **🛠️ Panel Admin & Knowledge Base 4-in-1 (`/beauty-admin`)**
   * Kelola **Produk Skincare**, **Panduan Tipe Kulit**, **Bahan Aktif**, dan **FAQ/Edukasi** dengan format Rupiah otomatis, urutan `latest()`, stempel waktu **WIB**, serta modal Edit/Hapus.

---

## 🏗️ Struktur Direktori Proyek

```text
beauty-ai-butler/
├── app/
│   └── Http/
│       └── Controllers/
│           └── BeautyChatController.php   # Logika chat AI, guardrail, CRUD admin & profil
├── bootstrap/                             # Inisialisasi & cache framework Laravel
├── config/
│   └── app.php                            # Konfigurasi aplikasi & zona waktu Asia/Jakarta (WIB)
├── database/
│   ├── factories/                         # Factory data pengujian
│   ├── migrations/                        # Skema tabel MySQL
│   └── seeders/                           # ProductSeeder, SkinGuideSeeder, IngredientLibrarySeeder, SkincareFaqSeeder
├── public/                                # Entry point index.php & aset statis publik
├── resources/
│   └── views/                             # beauty-chat.blade.php, beauty-admin.blade.php & layout Blade
├── routes/
│   └── web.php                            # Rute chat pelanggan, autentikasi & panel admin
├── storage/                               # Log aplikasi (laravel.log), cache & file sementara
├── tests/                                 # Pengujian otomatis
├── .env.example                           # Template konfigurasi (file .env asli tidak diunggah)
└── README.md                              # Dokumentasi proyek
```

---

## 🗄️ Komponen Data Utama (MySQL)

| Kelompok Data | Sumber / Lokasi | Fungsi |
| :--- | :--- | :--- |
| **Produk Skincare** | `migrations` & `ProductSeeder` | Katalog produk, kategori, harga numerik, kecocokan kulit & bahan. |
| **Panduan Tipe Kulit** | `migrations` & `SkinGuideSeeder` | Kata kunci, ciri-ciri, dan saran perawatan tipe kulit. |
| **Kamus Bahan Aktif** | `migrations` & `IngredientLibrarySeeder` | Manfaat bahan, kombinasi aman/dihindari, dan catatan ibu hamil. |
| **FAQ & Edukasi** | `migrations` & `SkincareFaqSeeder` | Jawaban terstruktur untuk pertanyaan umum & rutinitas. |
| **Profil, Pesanan & Tiket** | `migrations` & `BeautyChatController` | Preferensi kulit pengguna, status pesanan, riwayat chat & tiket bantuan. |

---

## 🚀 Cara Menjalankan di Komputer Lokal

```bash
# 1. Clone repositori
git clone [https://github.com/Meldaeliyana/Project__AI.git](https://github.com/Meldaeliyana/Project__AI.git)
cd Project__AI

# 2. Instal dependensi PHP
composer install

# 3. Salin konfigurasi lingkungan (jangan mengunggah .env ke GitHub)
copy .env.example .env
php artisan key:generate

# 4. Buat database MySQL di Laragon/HeidiSQL lalu sesuaikan DB_* di .env
# 5. Jalankan migrasi & seeder
php artisan migrate --seed

# 6. Jalankan server (pastikan Ollama aktif jika memakai respons AI lokal)
php artisan serve
```

> **Catatan keamanan:** File `.env` asli sengaja tidak disertakan di repositori karena berisi kredensial lokal; gunakan `.env.example` sebagai acuan saat setup.

---
