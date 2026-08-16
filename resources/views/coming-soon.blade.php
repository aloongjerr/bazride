<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'BazRide') }} - Coming Soon</title>
    <meta name="description" content="BazRide ialah platform pengurusan bas sekolah yang moden, selamat dan sistematik untuk pengusaha dan penjaga.">
    <meta name="author" content="BazRide">

    <!-- Theme Color -->
    <meta name="theme-color" content="#0B0B0B">

    <!-- SEO -->
    <meta name="robots" content="index, follow">

    <!-- Open Graph (Facebook / WhatsApp / LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="BazRide – Coming Soon">
    <meta property="og:description" content="Platform pengurusan bas sekolah yang lebih moden, selamat dan sistematik.">
    <meta property="og:image" content="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('temp/og-image.png') }}">
    <meta property="og:url" content="{{ config('app.url') }}">
    <meta property="og:site_name" content="BazRide">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="BazRide – Coming Soon">
    <meta name="twitter:description" content="Platform pengurusan bas sekolah yang lebih moden, selamat dan sistematik.">
    <meta name="twitter:image" content="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('temp/og-image.png') }}">

    @include('extra.favicons', ['storage' => \Illuminate\Support\Facades\Storage::disk('assets')])

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'poppins';
        }

    </style>
</head>
<body>
@php
    $logoUrl = \Illuminate\Support\Facades\Storage::disk('assets')->url('logo/logo-dark.png');
@endphp

<div class="relative min-h-screen flex items-center justify-center text-center px-6 overflow-hidden">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img
            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('temp/cs-background.jpg') }}"
            class="w-full h-full object-cover blur-sm scale-110"
        >
    </div>

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <!-- Content -->
    <div class="relative z-10 max-w-xl">

        <!-- Logo -->
        <div class="flex justify-center mb-8">
            <img src="{{ $logoUrl }}" class="w-52 md:w-56" alt="BazRide">
        </div>

        <!-- Coming Soon -->
        <p class="text-2xl md:text-3xl font-semibold text-[#3B9E9A] mb-6">
            Coming Soon
        </p>

        <!-- Description -->
        <p class="text-gray-300 text-lg">
            Platform pengurusan bas sekolah yang lebih moden, selamat dan sistematik.
        </p>

        <!-- Divider -->
        <div class="w-24 h-1 bg-[#F2B632] mx-auto mt-10 rounded"></div>

        <!-- Footer -->
        <p class="text-gray-400 text-sm mt-10">
            © {{ date('Y') }} BazRide Technologies. All rights reserved.
        </p>

    </div>

</div>

</body>
</html>
