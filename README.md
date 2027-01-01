<div align="center">
  <img src="simpul-banner-preview-white.png" alt="Simpul — Rangkai tautan, hubungkan cerita." width="900">

  <p><strong>Satu halaman. Banyak kemungkinan.</strong></p>

  <p>
    <a href="#tentang-simpul">Tentang</a> ·
    <a href="#fitur">Fitur</a> ·
    <a href="#teknologi">Teknologi</a> ·
    <a href="#menjalankan-secara-lokal">Instalasi</a>
  </p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-Language-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Tailwind_CSS-Styling-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/HTML5-Markup-E34F26?style=flat-square&logo=html5&logoColor=white" alt="HTML5">
  </p>
</div>

## Tentang Simpul

Simpul adalah platform berbagi tautan yang memungkinkan seseorang mengumpulkan berbagai tautan penting dalam satu halaman profil.

Dibuat untuk mereka yang ingin membagikan portofolio, media sosial, proyek, dan berbagai hal lainnya tanpa harus menyebarkan banyak alamat berbeda.

Punya banyak akun dan tautan sering kali membuat seseorang harus membagikannya satu per satu. Simpul mencoba menyederhanakan hal tersebut.

Setiap pengguna nantinya dapat memiliki halaman profil sendiri yang berisi informasi singkat dan kumpulan tautan yang bisa diakses melalui satu alamat.

## Fitur

Berikut beberapa hal yang menjadi fokus pengembangan Simpul:

- **Personal Profile** — halaman profil untuk memperkenalkan diri.
- **Link Collection** — mengumpulkan berbagai tautan dalam satu tempat.
- **Custom Profile URL** — alamat profil yang mudah dibagikan.
- **Responsive Interface** — tampilan yang menyesuaikan berbagai ukuran layar.

> **Catatan:** Simpul masih dalam tahap pengembangan. Daftar di atas merupakan fokus pengembangan dan belum tentu seluruhnya tersedia saat ini.

## Teknologi

| Teknologi | Penggunaan |
|---|---|
| [PHP](https://www.php.net/) | Bahasa pemrograman utama |
| [Laravel](https://laravel.com/) | Framework aplikasi |
| [Blade](https://laravel.com/docs/blade) | Template engine Laravel |
| [Tailwind CSS](https://tailwindcss.com/) | Styling antarmuka |
| HTML5 | Struktur halaman |

## Menjalankan Secara Lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang.

**1. Clone repository**

```bash
git clone https://github.com/MuhammadArfan09/simpul.git
cd simpul
```

**2. Install dependency**

```bash
composer install
npm install
```

**3. Siapkan konfigurasi environment**

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`.

**4. Jalankan migrasi database**

```bash
php artisan migrate
```

**5. Build frontend**

```bash
npm run build
```

**6. Jalankan aplikasi**

```bash
php artisan serve
```

Buka aplikasi melalui browser pada alamat:

```text
http://127.0.0.1:8000
```

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Status Pengembangan

Simpul masih dalam tahap pengembangan. Struktur, fitur, dan desain antarmuka dapat berubah selama proses pengerjaan.

---

<div align="center">
  <strong>Simpul</strong>
  <br>
  Merapikan tautan, menghubungkan banyak hal.
</div>
