@extends('layouts.app')

@section('title', 'Login - SmartStore')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
        {{-- Header --}}
        <div class="gradient-bg text-white p-8 text-center">
            <div class="text-5xl mb-2">📱</div>
            <h1 class="text-2xl font-bold">SmartStore</h1>
            <p class="text-sm opacity-90 mt-1">Toko Smartphone Terpercaya</p>
        </div>

        {{-- Form Login --}}
        <form action="{{ route('login.submit') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div>
                <h2 class="text-xl font-semibold text-gray-800">Selamat Datang 👋</h2>
                <p class="text-sm text-gray-500">Silakan masuk untuk melanjutkan</p>
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    required
                    placeholder="Masukkan username Anda"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
                <p class="text-xs text-gray-400 mt-1">* Simulasi login, password tidak divalidasi</p>
            </div>

            <button
                type="submit"
                class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-lg"
            >
                Masuk →
            </button>

            <p class="text-center text-xs text-gray-500">
                © 2026 SmartStore. UTS PWEB Genap 2025/2026.
            </p>
        </form>
    </div>
</div>
@endsection