<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Wajah - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <span class="font-bold text-lg text-gray-800">Absensi Wajah</span>
        <div class="flex gap-4">
            <a href="{{ route('siswa.index') }}" class="text-gray-600 hover:text-blue-600">Data Siswa</a>
            <a href="{{ route('absensi.index') }}" class="text-gray-600 hover:text-blue-600">Absensi</a>
        </div>
        <a href="{{ route('kelas.index') }}" class="text-gray-600 hover:text-blue-600">Data Kelas</a>
    </nav>

    <!-- Konten halaman -->
    <main class="p-6">
        @yield('content')
    </main>

</body>

</html>