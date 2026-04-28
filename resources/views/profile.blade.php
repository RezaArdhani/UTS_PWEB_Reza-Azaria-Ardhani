@extends('layouts.app')

@section('title', 'Profile - SmartStore')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header Profile Card --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <div class="gradient-bg h-32"></div>
        <div class="px-6 pb-6 -mt-12">
            <div class="w-24 h-24 rounded-full bg-white border-4 border-white shadow-lg flex items-center justify-center text-4xl font-bold text-purple-600">
                {{ strtoupper(substr($profile['username'], 0, 1)) }}
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mt-3">{{ $profile['nama'] }}</h1>
            <p class="text-gray-500">@ {{ $profile['username'] }}</p>
            <span class="inline-block mt-2 px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-medium">
                {{ $profile['role'] }}
            </span>
        </div>
    </div>

    {{-- Detail Info --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">📋 Informasi Akun</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Email</p>
                <p class="text-sm font-medium text-gray-800">{{ $profile['email'] }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Telepon</p>
                <p class="text-sm font-medium text-gray-800">{{ $profile['telepon'] }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Bergabung Sejak</p>
                <p class="text-sm font-medium text-gray-800">{{ $profile['bergabung'] }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Username Login</p>
                <p class="text-sm font-medium text-gray-800">{{ $username }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg md:col-span-2">
                <p class="text-xs text-gray-500">Alamat</p>
                <p class="text-sm font-medium text-gray-800">{{ $profile['alamat'] }}</p>
            </div>
        </div>
    </div>

    {{-- Riwayat Aktivitas (render array @foreach) --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">🕒 Riwayat Aktivitas</h2>
        <ul class="space-y-2">
            @foreach($riwayat as $log)
                <li class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                    <span class="text-sm text-gray-700">{{ $log }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3">
        <a href="{{ route('dashboard', ['username' => $username]) }}"
           class="flex-1 text-center bg-white border border-gray-300 text-gray-700 px-5 py-3 rounded-lg font-medium hover:bg-gray-50 transition">
            ← Kembali ke Dashboard
        </a>
        <a href="{{ route('logout') }}"
           class="flex-1 text-center gradient-bg text-white px-5 py-3 rounded-lg font-medium hover:opacity-90 transition">
            Logout
        </a>
    </div>

</div>
@endsection