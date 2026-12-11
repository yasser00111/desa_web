<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#14532D">
        <title inertia>{{ config('app.name', 'Smart Village Desa Kamiri') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />
        @routes
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx'])
        @inertiaHead
    </head>
    <body class="bg-white text-[#26352A] antialiased selection:bg-[#DCFCE7] selection:text-[#14532D]">
        @inertia
    </body>
</html>
