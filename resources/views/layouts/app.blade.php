<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartStore - Toko Smartphone')</title>

    {{-- Tailwind CSS via CDN (bebas diganti native CSS / Bootstrap) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font & Icon --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- Navbar Component --}}
    @include('components.navbar', ['username' => $username ?? null])

    {{-- Konten Utama --}}
    <main class="flex-grow container mx-auto px-4 py-8">
        @yield('content')
    </main>

    {{-- Footer Component --}}
    @include('components.footer')

    @yield('scripts')
</body>
</html>