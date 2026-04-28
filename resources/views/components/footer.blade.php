{{-- Footer Component --}}
<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xl">📱</span>
                <span class="font-semibold text-gray-800">SmartStore</span>
                <span class="text-xs text-gray-500">· Toko Smartphone Terpercaya</span>
            </div>

            <p class="text-xs text-gray-500 text-center">
                © {{ date('Y') }} SmartStore. Dibuat untuk UTS PWEB Genap 2025/2026.
            </p>

            <div class="flex items-center gap-3 text-xs text-gray-500">
                <a href="#" class="hover:text-purple-600">Tentang</a>
                <span>·</span>
                <a href="#" class="hover:text-purple-600">Kontak</a>
                <span>·</span>
                <a href="#" class="hover:text-purple-600">Privasi</a>
            </div>
        </div>
    </div>
</footer>