<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profil Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md text-center">
        
        {{-- Menampilkan Foto Siswa --}}
        <img class="w-32 h-32 mx-auto rounded-full object-cover" src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}">

        {{-- Menampilkan Username atau Nama Unik (opsional) --}}
        <p class="text-gray-500 mt-4">{{ $student['username'] }}</p>

        {{-- Menampilkan Nama Lengkap --}}
        <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $student['nama'] }}</h1>

        {{-- Menampilkan Kelas dan Hobi --}}
        <p class="text-gray-600">{{ $student['kelas'] }} | {{ $student['hobi'] }}</p>

        {{-- Menampilkan Deskripsi --}}
        <p class="text-gray-700 mt-4">{{ $student['deskripsi'] }}</p>

        {{-- Tombol Aksi --}}
        <div class="mt-6 flex justify-center gap-4">
            <button class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Edit Profile</button>
            <button class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete Account</button>
        </div>
    </div>
</body>
</html>
