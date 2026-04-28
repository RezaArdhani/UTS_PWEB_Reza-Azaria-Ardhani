<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * PageController
 *
 * Mengatur seluruh alur halaman aplikasi Toko Smartphone:
 * - Login  : menampilkan form login
 * - Dashboard : menerima username dan menampilkan ringkasan toko
 * - Pengelolaan : menampilkan daftar produk smartphone (array) via @foreach
 * - Profile : menampilkan data user yang login
 */
class PageController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Memproses form login dan meneruskan username ke dashboard.
     */
    public function doLogin(Request $request)
    {
        $username = $request->input('username', 'Guest');

        // Redirect ke dashboard dengan membawa username (Request Parameter)
        return redirect()->route('dashboard', ['username' => $username]);
    }

    /**
     * Menampilkan dashboard dengan data ringkasan toko smartphone.
     */
    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');

        // Data ringkasan (array) yang di-render di view
        $summary = [
            ['label' => 'Total Produk',    'value' => 12, 'icon' => '📱'],
            ['label' => 'Produk Terjual',  'value' => 47, 'icon' => '💰'],
            ['label' => 'Stok Tersedia',   'value' => 89, 'icon' => '📦'],
            ['label' => 'Pelanggan Aktif', 'value' => 23, 'icon' => '👥'],
        ];

        // Aktivitas terbaru (array untuk @foreach)
        $recentActivities = [
            'Pelanggan Andi membeli iPhone 15 Pro',
            'Stok Samsung Galaxy S24 ditambah 10 unit',
            'Xiaomi Redmi Note 13 mendapat ulasan bintang 5',
            'Promo flash sale OPPO Reno 11 dimulai',
            'Vivo V30 terjual 3 unit hari ini',
        ];

        return view('dashboard', compact('username', 'summary', 'recentActivities'));
    }

    /**
     * Menampilkan halaman pengelolaan produk smartphone.
     * Data array dikirim dari Controller -> di-render di View via @foreach.
     */
    public function pengelolaan(Request $request)
    {
        $username = $request->query('username', 'Guest');

        // Data produk smartphone (array of associative array)
        $smartphones = [
            [
                'id'     => 1,
                'nama'   => 'iPhone 15 Pro Max',
                'brand'  => 'Apple',
                'harga'  => 21499000,
                'stok'   => 8,
                'warna'  => 'Natural Titanium',
                'ram'    => '8 GB',
                'storage'=> '256 GB',
            ],
            [
                'id'     => 2,
                'nama'   => 'Samsung Galaxy S24 Ultra',
                'brand'  => 'Samsung',
                'harga'  => 19999000,
                'stok'   => 12,
                'warna'  => 'Titanium Black',
                'ram'    => '12 GB',
                'storage'=> '512 GB',
            ],
            [
                'id'     => 3,
                'nama'   => 'Xiaomi 14 Pro',
                'brand'  => 'Xiaomi',
                'harga'  => 11999000,
                'stok'   => 20,
                'warna'  => 'Jade Green',
                'ram'    => '12 GB',
                'storage'=> '256 GB',
            ],
            [
                'id'     => 4,
                'nama'   => 'OPPO Find X7 Ultra',
                'brand'  => 'OPPO',
                'harga'  => 13499000,
                'stok'   => 15,
                'warna'  => 'Ocean Blue',
                'ram'    => '12 GB',
                'storage'=> '256 GB',
            ],
            [
                'id'     => 5,
                'nama'   => 'Vivo X100 Pro',
                'brand'  => 'Vivo',
                'harga'  => 12499000,
                'stok'   => 10,
                'warna'  => 'Asteroid Black',
                'ram'    => '16 GB',
                'storage'=> '512 GB',
            ],
            [
                'id'     => 6,
                'nama'   => 'Google Pixel 8 Pro',
                'brand'  => 'Google',
                'harga'  => 14999000,
                'stok'   => 6,
                'warna'  => 'Obsidian',
                'ram'    => '12 GB',
                'storage'=> '256 GB',
            ],
            [
                'id'     => 7,
                'nama'   => 'Realme GT 5 Pro',
                'brand'  => 'Realme',
                'harga'  => 8499000,
                'stok'   => 25,
                'warna'  => 'Red Rock',
                'ram'    => '12 GB',
                'storage'=> '256 GB',
            ],
            [
                'id'     => 8,
                'nama'   => 'ASUS ROG Phone 8',
                'brand'  => 'ASUS',
                'harga'  => 15999000,
                'stok'   => 5,
                'warna'  => 'Phantom Black',
                'ram'    => '16 GB',
                'storage'=> '512 GB',
            ],
        ];

        return view('pengelolaan', compact('username', 'smartphones'));
    }

    /**
     * Menampilkan halaman profile user.
     */
    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');

        // Data profile (bisa diganti sesuai kebutuhan)
        $profile = [
            'username'  => $username,
            'nama'      => ucfirst($username) . ' Santoso',
            'email'     => strtolower($username) . '@smartstore.id',
            'role'      => 'Administrator Toko',
            'bergabung' => '10 Januari 2024',
            'alamat'    => 'Jl. Merdeka No. 12, Jember, Jawa Timur',
            'telepon'   => '+62 812-3456-7890',
        ];

        // Riwayat aktivitas (array) - opsional untuk ditampilkan
        $riwayat = [
            'Login pada 28 April 2026, 08:15 WIB',
            'Menambahkan produk iPhone 15 Pro Max',
            'Mengupdate stok Samsung Galaxy S24',
            'Menghapus produk lama Nokia 3310',
        ];

        return view('profile', compact('username', 'profile', 'riwayat'));
    }

    /**
     * Logout - kembali ke halaman login.
     */
    public function logout()
    {
        return redirect()->route('login');
    }
}