<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Tailwind & Mazer CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mazer.css') }}">

    @stack('styles')
</head>
<body class="bg-gray-100">
    <div id="app" class="flex">
        @include('partials.sidebar')

        <div class="flex-1 flex flex-col">
            @include('partials.header')

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/alpine.min.js') }}"></script>
    <script src="{{ asset('assets/js/mazer.js') }}"></script>
    @stack('scripts')
</body>
</html>
