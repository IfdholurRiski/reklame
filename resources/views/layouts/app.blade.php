<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aremania Reklame') - Printing, Branding & Reklame</title>
    <meta name="description" content="@yield('meta_description', 'Aremania Reklame - Solusi Printing, Branding & Reklame Profesional di Malang')">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link { @apply text-gray-600 hover:text-gray-900 text-sm font-medium transition-colors duration-200; }
        .btn-primary { @apply bg-gray-900 text-white px-6 py-2.5 text-sm font-medium hover:bg-gray-700 transition-colors duration-200; }
        .btn-wa { @apply bg-green-600 text-white px-6 py-2.5 text-sm font-medium hover:bg-green-700 transition-colors duration-200 inline-flex items-center gap-2; }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-gray-900">

    {{-- NAVBAR --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="text-xl font-bold tracking-tight text-gray-900">AREMANIA</span>
                    <span class="text-xs font-medium text-gray-400 tracking-widest uppercase border-l border-gray-300 pl-3">Reklame</span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'text-gray-900 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'text-gray-900 font-semibold' : '' }}">Tentang</a>
                    <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'text-gray-900 font-semibold' : '' }}">Layanan</a>
                    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'text-gray-900 font-semibold' : '' }}">Produk</a>
                    <a href="{{ route('portfolio.index') }}" class="nav-link {{ request()->routeIs('portfolio.*') ? 'text-gray-900 font-semibold' : '' }}">Portofolio</a>
                    <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'text-gray-900 font-semibold' : '' }}">Blog</a>
                </div>

                {{-- CTA --}}
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('contact.index') }}" class="btn-primary">Hubungi Kami</a>
                </div>

                {{-- Mobile Hamburger --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-4 flex flex-col gap-4">
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('about') }}" class="nav-link">Tentang</a>
                <a href="{{ route('services') }}" class="nav-link">Layanan</a>
                <a href="{{ route('products.index') }}" class="nav-link">Produk</a>
                <a href="{{ route('portfolio.index') }}" class="nav-link">Portofolio</a>
                <a href="{{ route('blog.index') }}" class="nav-link">Blog</a>
                <a href="{{ route('contact.index') }}" class="btn-primary text-center">Hubungi Kami</a>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="pt-16">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-400 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <h3 class="text-white font-bold text-lg mb-3">AREMANIA REKLAME</h3>
                    <p class="text-sm leading-relaxed">Solusi profesional untuk kebutuhan printing, branding, dan reklame bisnis Anda.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm tracking-widest uppercase">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Layanan</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition-colors">Produk</a></li>
                        <li><a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors">Portofolio</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm tracking-widest uppercase">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2"><i class="fab fa-whatsapp text-green-400"></i> <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}" class="hover:text-white transition-colors">WhatsApp</a></li>
                        <li class="flex items-center gap-2"><i class="fas fa-envelope"></i> {{ \App\Models\SiteSetting::get('email') }}</li>
                        <li class="flex items-center gap-2"><i class="fas fa-map-marker-alt"></i> {{ \App\Models\SiteSetting::get('address') }}</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs">
                <p>&copy; {{ date('Y') }} Aremania Reklame. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>