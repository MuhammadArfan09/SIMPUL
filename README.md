# Simpul

**Satu halaman. Banyak kemungkinan.**

Simpul adalah platform berbagi tautan yang memungkinkan seseorang mengumpulkan berbagai tautan penting dalam satu halaman profil.

Dibuat untuk mereka yang ingin membagikan portofolio, media sosial, proyek, dan berbagai hal lainnya tanpa harus menyebarkan banyak alamat berbeda.

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-Language-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Tailwind_CSS-Styling-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/HTML5-Markup-E34F26?style=flat-square&logo=html5&logoColor=white" alt="HTML5">
</p>

## Tentang Simpul

Punya banyak akun dan tautan sering kali membuat seseorang harus membagikannya satu per satu. Simpul mencoba menyederhanakan hal tersebut.

Setiap pengguna nantinya dapat memiliki halaman profil sendiri yang berisi informasi singkat dan kumpulan tautan yang bisa diakses melalui satu alamat.

## Fitur

Beberapa hal yang menjadi fokus pengembangan:

- **Personal Profile** — halaman profil untuk memperkenalkan diri.
- **Link Collection** — mengumpulkan berbagai tautan dalam satu tempat.
- **Custom Profile URL** — alamat profil yang mudah dibagikan.
- **Responsive Interface** — tampilan yang menyesuaikan berbagai ukuran layar.

## Teknologi

| Teknologi | Penggunaan |
|---|---|
| PHP | Bahasa pemrograman utama |
| Laravel | Framework aplikasi |
| Blade | Template engine |
| Tailwind CSS | Styling antarmuka |
| HTML5 | Struktur halaman |

## Menjalankan Secara Lokal

Clone repository:

```bash
git clone https://github.com/MuhammadArfan09/simpul.git
cd simpul
```

Install dependency:

```bash
composer install
npm install
```

Siapkan konfigurasi:

```bash
cp .env.example .env
php artisan key:generate
```

Konfigurasikan database melalui `.env`, kemudian jalankan migrasi:

```bash
php artisan migrate
```

Build frontend:

```bash
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` melalui browser.

## Status Pengembangan

Simpul masih dalam tahap pengembangan. Struktur, fitur, dan desain antarmuka masih dapat berubah selama proses pengerjaan.

---

<p align="center">
  <strong>Simpul</strong><br>
  Merapikan tautan, menghubungkan banyak hal.
</p>
