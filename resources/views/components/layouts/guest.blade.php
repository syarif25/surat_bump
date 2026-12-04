<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>{{ $title ? $title . ' - ' : '' }}e-Surat BUMP</title>
    <link rel="icon" type="image/png" href="{{ asset('p2s2_fav.png') }}"/>
    
    <!-- Tabler Core CSS -->
    <link href="{{ asset('vendor/tabler/css/tabler.min.css') }}" rel="stylesheet"/>
    
    <!-- Alpine.js -->
    <script defer src="{{ asset('vendor/alpinejs/alpine.min.js') }}"></script>
    
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root {
            --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }
        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="d-flex flex-column">
    {{ $slot }}

    <!-- Tabler Core JS -->
    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}" defer></script>
</body>
</html>
