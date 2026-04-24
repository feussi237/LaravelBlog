<!-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk -->
<!DOCTYPE html>
    <html>
    <head>
        <title>@yield('title')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <x-navbar/>
        <main>
            @yield('content')
        </main>
        <x-footer/>
        <script src="https://cdn.tailwindcss.com"></script>
        @stack('scripts')
    </body>
</html>
