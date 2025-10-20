<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Perpustakaan</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">
    
    <x-navbar />

    <main class="min-h-screen p-6">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>
