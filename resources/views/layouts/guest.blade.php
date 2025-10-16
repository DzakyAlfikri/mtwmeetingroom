<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden bg-blue-900">
            <!-- Background Image with fallback -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
                 style="background-image: url('{{ asset('images/bg-login.jpg') }}'), linear-gradient(135deg, #1e3a8a, #3b82f6);">
            </div>
            
            <!-- Gradient Overlay with reduced opacity to show background -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-blue-800/60 to-blue-700/50"></div>
            
            <!-- Content with z-index -->
            <div class="relative z-10">
                <!-- PLN Logo/Branding -->
                <div class="mb-8">
                    <div class="flex flex-col items-center">
                        <h1 class="text-2xl font-bold text-white mb-2">MTW Meeting Room</h1>
                        <p class="text-blue-200 text-center text-sm">Sistem Manajemen Ruang Rapat</p>
                    </div>
                </div>

                <div class="w-full sm:max-w-md px-6 py-8 bg-white/95 backdrop-blur-sm shadow-2xl overflow-hidden sm:rounded-xl border border-white/20">
                    {{ $slot }}
                </div>
                
                <!-- Footer -->
                <div class="mt-8 text-center">
                    <p class="text-blue-200 text-sm">© {{ date('Y') }} PT PLN (Persero). All rights reserved.</p>
                </div>
            </div>
        </div>
    </body>
</html>
