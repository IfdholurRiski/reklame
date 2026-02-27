<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Aremania Reklame') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex flex-col items-center justify-center py-12 px-4">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="mb-8 text-center">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">AREMANIA</h1>
        <p class="text-xs text-gray-400 tracking-widest uppercase mt-1">Reklame</p>
    </a>

    {{-- Card --}}
    <div class="w-full max-w-md bg-white border border-gray-200 rounded p-8 shadow-sm">
        {{ $slot }}
    </div>

</div>

</body>
</html>