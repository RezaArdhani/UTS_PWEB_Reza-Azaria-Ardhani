@extends('layouts.app')

@section('title', 'Pengelolaan Produk - SmartStore')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📱 Pengelolaan Smartphone</h1>
            <p class="text-gray-500 mt-1">Daftar katalog produk smartphone di toko</p>
        </div>
        <button
            onclick="alert('Simulasi: Fitur tambah produk')"
            class="gradient-bg text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-90 transition shadow">
            + Tambah Produk
        </button>
    </div>

    {{-- Tabel Produk (desktop) --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden hidden md:block">
        <table class="w-full">
            <thead class="gradient-bg text-white">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">#</th>
                    <th class="px-4 py-3 text-left text-sm">Nama Produk</th>
                    <th class="px-4 py-3 text-left text-sm">Brand</th>
                    <th class="px-4 py-3 text-left text-sm">RAM / Storage</th>
                    <th class="px-4 py-3 text-left text-sm">Warna</th>
                    <th class="px-4 py-3 text-right text-sm">Harga</th>
                    <th class="px-4 py-3 text-center text-sm">Stok</th>
                    <th class="px-4 py-3 text-center text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($smartphones as $sp)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sp['id'] }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $sp['nama'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sp['brand'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sp['ram'] }} / {{ $sp['storage'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $sp['warna'] }}</td>
                        <td class="px-4 py-3 text-sm text-right font-semibold text-purple-700">
                            Rp {{ number_format($sp['harga'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold
                                {{ $sp['stok'] > 10 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $sp['stok'] }} unit
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center space-x-1">
                            <button class="text-blue-600 hover:underline text-sm" onclick="alert('Edit {{ $sp['nama'] }}')">Edit</button>
                            <button class="text-red-600 hover:underline text-sm" onclick="alert('Hapus {{ $sp['nama'] }}')">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Card Grid (mobile) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden">
        @foreach($smartphones as $sp)
            <div class="bg-white rounded-xl shadow p-4 card-hover">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-semibold text-gray-800">{{ $sp['nama'] }}</h3>
                    <span class="text-xs px-2 py-1 rounded bg-purple-100 text-purple-700">{{ $sp['brand'] }}</span>
                </div>
                <p class="text-xs text-gray-500">{{ $sp['ram'] }} / {{ $sp['storage'] }} · {{ $sp['warna'] }}</p>
                <div class="flex items-center justify-between mt-3">
                    <p class="font-bold text-purple-700">Rp {{ number_format($sp['harga'], 0, ',', '.') }}</p>
                    <span class="text-xs {{ $sp['stok'] > 10 ? 'text-green-600' : 'text-yellow-600' }}">Stok: {{ $sp['stok'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Info total --}}
    <div class="bg-white rounded-xl p-4 shadow text-center text-sm text-gray-600">
        Menampilkan <strong>{{ count($smartphones) }}</strong> produk smartphone. Login sebagai: <strong>{{ $username }}</strong>
    </div>

</div>
@endsection