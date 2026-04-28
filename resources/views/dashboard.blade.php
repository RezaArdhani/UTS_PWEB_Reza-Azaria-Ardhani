@extends('layouts.app')

@section('title', 'Dashboard - SmartStore')

@section('content')
<div class="space-y-6">

    {{-- Greeting --}}
    <div class="gradient-bg text-white rounded-2xl p-6 shadow-lg">
        <h1 class="text-2xl md:text-3xl font-bold">
            Halo, {{ $username }} 👋
        </h1>
        <p class="opacity-90 mt-1">Selamat datang kembali di Dashboard SmartStore</p>
    </div>

    {{-- Statistik Cards (render array dengan @foreach) --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($summary as $item)
            <div class="bg-white rounded-xl p-5 shadow card-hover">
                <div class="text-3xl mb-2">{{ $item['icon'] }}</div>
                <p class="text-sm text-gray-500">{{ $item['label'] }}</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $item['value'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-white rounded-2xl p-6 shadow">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">🔔 Aktivitas Terbaru</h2>
        <ul class="space-y-3">
            @foreach($recentActivities as $index => $activity)
                <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <span class="flex-shrink-0 w-8 h-8 rounded-full gradient-bg text-white flex items-center justify-center text-sm font-semibold">
                        {{ $index + 1 }}
                    </span>
                    <p class="text-gray-700 text-sm">{{ $activity }}</p>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Quick Actions --}}
    <div class="grid md:grid-cols-2 gap-4">
        <a href="{{ route('pengelolaan', ['username' => $username]) }}"
           class="bg-white rounded-xl p-5 shadow card-hover flex items-center gap-4 border-l-4 border-purple-500">
            <div class="text-4xl">📱</div>
            <div>
                <h3 class="font-semibold text-gray-800">Kelola Produk</h3>
                <p class="text-sm text-gray-500">Lihat & kelola katalog smartphone</p>
            </div>
        </a>

        <a href="{{ route('profile', ['username' => $username]) }}"
           class="bg-white rounded-xl p-5 shadow card-hover flex items-center gap-4 border-l-4 border-blue-500">
            <div class="text-4xl">👤</div>
            <div>
                <h3 class="font-semibold text-gray-800">Profil Saya</h3>
                <p class="text-sm text-gray-500">Lihat detail akun Anda</p>
            </div>
        </a>
    </div>

</div>
@endsection