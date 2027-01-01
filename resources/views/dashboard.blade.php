<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FNARO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-950 p-8 text-white">

    <h1 class="text-3xl font-bold text-red-500">FNARO</h1>

    <h2 class="mt-8 text-2xl font-semibold">
        Selamat datang, {{ auth()->user()->name }}!
    </h2>

    <p class="mt-2 text-gray-400">
        Jenis akun: {{ ucfirst(auth()->user()->role) }}
    </p>

    <form action="{{ route('logout') }}" method="POST" class="mt-6">
        @csrf
        <button type="submit" class="rounded-lg bg-red-600 px-5 py-3">
            Keluar
        </button>
    </form>

</body>
</html>