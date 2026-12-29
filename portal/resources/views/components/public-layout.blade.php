<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' - Universitas Pendidikan Nusantara' : 'Universitas Pendidikan Nusantara' }}</title>
    <meta name="description" content="{{ $description ?? 'Portal resmi Universitas Pendidikan Nusantara: profil kampus, berita, pengumuman, dan repositori perangkat ajar.' }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col">
    <x-navbar />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
