<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <h1 class="text-3xl font-bold text-center mb-8">Daftar Siswa Kelas 12 TKJ 1</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($students as $student)
            <div class="bg-white shadow-lg rounded-lg p-4 text-center">
                <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="w-24 h-24 mx-auto rounded-full object-cover">
                <h2 class="text-xl font-semibold mt-2">{{ $student['nama'] }}</h2>
                <p class="text-gray-500">{{ $student['kelas'] }} | {{ $student['hobi'] }}</p>
                <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($student['deskripsi'], 60) }}</p>
                <a href="/students/{{ $student['id'] }}" class="inline-block mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Lihat Profil</a>
            </div>
        @endforeach
    </div>
</body>
</html>
