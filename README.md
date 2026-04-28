# UTS PWEB - SmartStore (Toko Smartphone)

Aplikasi web penjualan smartphone sederhana menggunakan **Laravel murni** dengan arsitektur **MVC**. Dibuat untuk memenuhi tugas UTS Pemrograman Web Genap 2025/2026.

## 🎯 Fitur
- Login (simulasi) dengan pengiriman **username** via Request Parameter
- Dashboard dengan ringkasan toko & aktivitas terbaru
- Pengelolaan daftar produk smartphone (render array via `@foreach`)
- Halaman Profile menampilkan data user yang login
- Navbar & Footer sebagai Blade Component

## 📁 Struktur File

```
├── routes/
│   └── web.php
├── app/Http/Controllers/
│   └── PageController.php
└── resources/views/
    ├── layouts/
    │   └── app.blade.php
    ├── login.blade.php
    ├── dashboard.blade.php
    ├── pengelolaan.blade.php
    ├── profile.blade.php
    └── components/
        ├── navbar.blade.php
        └── footer.blade.php
```

## 🚀 Cara Menjalankan

1. Pastikan kamu sudah install **Laravel 11** di VSCode:
   ```bash
   composer create-project laravel/laravel uts_pweb_smartphone
   cd uts_pweb_smartphone
   ```

2. Copy semua file di repo ini ke struktur folder Laravel-mu sesuai path-nya.

3. Buat Controller-nya (jika belum ada):
   ```bash
   php artisan make:controller PageController
   ```
   lalu ganti isinya dengan `app/Http/Controllers/PageController.php` dari sini.

4. Jalankan project:
   ```bash
   php artisan serve
   ```

5. Buka browser di `http://127.0.0.1:8000`

## 🛠️ Blade Directives yang Digunakan
- `@extends('layouts.app')` — di semua view
- `@section('title')` / `@section('content')` + `@endsection`
- `@yield('title')` / `@yield('content')` — di `layouts/app.blade.php`
- `@include('components.navbar')` / `@include('components.footer')`
- `@foreach` — untuk render array produk, aktivitas, riwayat
- `@csrf` — di form login
- `@if` / `@else` — di navbar

## 📝 Catatan
- Styling menggunakan **Tailwind CSS via CDN** (bebas diganti Bootstrap / CSS native).
- Tidak menggunakan database (sesuai ketentuan UTS).
- Data array smartphone ada di `PageController.php` method `pengelolaan()`.
- Username dikirim dari form login → dashboard → profile menggunakan query parameter (`?username=...`).