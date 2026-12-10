<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> @yield('title', 'PTMS') </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex h-screen overflow-hidden">

    <x-layouts.sidebar />

    <div class="flex flex-1 flex-col overflow-hidden">
        <x-layouts.navbar />

        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
    <script src="{{ asset('js/helper.js') }}"></script>
    @stack('scripts')
</body>

</html>
