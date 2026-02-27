<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard') | Aremania Reklame</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
    @stack('styles')
</head>
<body class="bg-gray-50">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col fixed h-full z-40 transition-transform duration-300">
        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-gray-800">
            <h1 class="font-bold text-lg tracking-tight">AREMANIA</h1>
            <p class="text-xs text-gray-400 mt-0.5">Admin Panel</p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-4 overflow-y-auto space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-home w-4"></i> Dashboard
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Konten</p>

            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-box w-4"></i> Produk
            </a>
            <a href="{{ route('admin.portfolios.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolios*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-images w-4"></i> Portofolio
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-cogs w-4"></i> Layanan
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="sidebar-link {{ request()->routeIs('admin.blogs*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-newspaper w-4"></i> Blog
            </a>
            <a href="{{ route('admin.team.index') }}" class="sidebar-link {{ request()->routeIs('admin.team*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-users w-4"></i> Tim
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-tags w-4"></i> Kategori
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Pesan Masuk</p>

            <a href="{{ route('admin.quotes.index') }}" class="sidebar-link {{ request()->routeIs('admin.quotes*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-file-invoice w-4"></i> Request Quote
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.contacts*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-envelope w-4"></i> Pesan Kontak
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Pengaturan</p>

            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} flex items-center gap-3 px-3 py-2.5 rounded text-sm transition-colors">
                <i class="fas fa-sliders-h w-4"></i> Site Settings
            </a>
        </nav>

        {{-- User --}}
        <div class="px-4 py-4 border-t border-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white transition-colors text-sm">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 ml-64 flex flex-col overflow-hidden">
        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-gray-500 hover:text-gray-800 flex items-center gap-2">
                <i class="fas fa-external-link-alt text-xs"></i> Lihat Website
            </a>
        </header>

        {{-- Alert --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>