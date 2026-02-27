<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Aremania Reklame</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

<div class="w-full max-w-sm px-4">
    {{-- Logo --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">AREMANIA</h1>
        <p class="text-xs text-gray-400 tracking-widest uppercase mt-1">Admin Panel</p>
    </div>

    {{-- Card --}}
    <div class="bg-white border border-gray-200 p-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Masuk ke Dashboard</h2>

        {{-- Session Status --}}
        @if (session('status'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm mb-4">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500 @error('email') border-red-400 @enderror">
                @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4">
                    <span class="text-sm text-gray-600">Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full bg-gray-900 text-white py-2.5 text-sm font-medium hover:bg-gray-700 transition-colors">
                Masuk
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-6">
        &copy; {{ date('Y') }} Aremania Reklame
    </p>
</div>

</body>
</html>