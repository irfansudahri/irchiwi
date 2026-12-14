<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Irchiwi adalah perusahaan software house yang membangun aplikasi web, mobile, dan arsitektur cloud berstandar produksi.')">
    <title>@yield('title', 'Irchiwi — Software House & Engineering Partner')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased selection:bg-teal-100 selection:text-teal-950">
    <a href="#main-content" class="skip-link visually-hidden">Langsung ke konten utama</a>

    @yield('body')
</body>
</html>
