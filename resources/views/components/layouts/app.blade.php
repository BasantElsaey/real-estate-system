<!DOCTYPE html>
<html lang="en" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ setting('site_name', 'Luxury Estate') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background: #0f0f0f; color: #e5e7eb; }
        .font-title { font-family: 'Playfair Display', serif; }
        h1::after, h2::after, h3::after, h4::after {
            content: ''; position: absolute; bottom: -12px; left: 50%; transform: translateX(-50%);
            width: 120px; height: 5px;
            background: linear-gradient(90deg, #d4af37, #f5d28a, #d4af37);
            border-radius: 10px; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.5);
        }
        .btn-primary { @apply bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-black font-bold py-5 px-16 rounded-full text-xl transition-all duration-300 transform hover:scale-110 shadow-2xl border-4 border-amber-700; }
        .card { transition: all 0.5s ease; border-radius: 2rem; overflow: hidden; background: #1a1a1a; }
        .card:hover { transform: translateY(-25px) scale(1.02); box-shadow: 0 40px 80px rgba(212, 175, 55, 0.25); }
        .price-badge { @apply absolute top-6 left-6 bg-gradient-to-r from-amber-500 to-yellow-500 text-black font-black text-2xl px-8 py-4 rounded-full shadow-2xl; }
    </style>
    @yield('styles')
</head>
<body class="text-white">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @yield('scripts')
</body>
</html>