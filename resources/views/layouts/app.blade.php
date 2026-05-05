<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
          rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 flex">

        {{-- Sidebar --}}
        @include('layouts.navigation')

        {{-- Main Content --}}
        <div id="app-main-content" class="flex-1 overflow-x-hidden transition-all duration-300">

            @isset($header)
                <header class="bg-white shadow">
                    <div class="px-6 py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="px-6 py-6">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            if (!sidebar) return;
            sidebar.classList.toggle('hidden');
        }
    </script>
</body>
</html>