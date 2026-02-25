<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HotelApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-white dark:bg-boxdark-2 text-body dark:text-bodydark transition-colors duration-300" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <div class="min-h-screen flex flex-wrap items-center justify-center lg:justify-between">
        
        <!-- Left Side: Form Area -->
        <div class="w-full lg:w-1/2 p-4 sm:p-12.5 xl:p-17.5 relative h-screen flex flex-col justify-center overflow-y-auto bg-white dark:bg-boxdark-2">
            
            <!-- Back to Dashboard Link -->
            <div class="absolute top-6 left-6 sm:top-10 sm:left-10">
                <a href="/" class="flex items-center gap-2 text-sm font-medium text-body dark:text-gray-400 hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <div class="w-full max-w-[500px] mx-auto">
                {{ $slot }}
            </div>
        </div>

        <!-- Right Side: Branding Area -->
        <div class="hidden lg:block w-full lg:w-1/2 min-h-screen bg-primary dark:bg-[#1C2434] relative overflow-hidden transition-colors duration-300">
            <!-- Grid Background (Lines only) -->
            <div class="absolute inset-0" style="background-image: linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px); background-size: 50px 50px;"></div>
            
            <!-- Top Right Highlight Blocks -->
            <div class="absolute top-0 right-0 z-0">
                <div class="flex flex-col items-end">
                    <div class="flex">
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                    </div>
                    <div class="flex">
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/5 dark:bg-white/5"></div>
                    </div>
                    <div class="flex">
                        <div class="w-[50px] h-[50px] bg-white/5 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                    </div>
                </div>
            </div>

            <!-- Bottom Left Highlight Blocks -->
            <div class="absolute bottom-0 left-0 z-0">
                <div class="flex flex-col-reverse items-start">
                    <div class="flex">
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                    </div>
                    <div class="flex">
                        <div class="w-[50px] h-[50px] bg-white/5 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                        <div class="w-[50px] h-[50px]"></div>
                    </div>
                     <div class="flex">
                        <div class="w-[50px] h-[50px]"></div>
                        <div class="w-[50px] h-[50px] bg-white/10 dark:bg-white/5"></div>
                    </div>
                </div>
            </div>

            <div class="absolute top-0 left-0 w-full h-full flex flex-col items-center justify-center text-center p-10 z-10">
                
                <!-- Logo & Text Inline Layout -->
                <div class="flex items-center gap-4 mb-4">
                    <!-- Logo / Icon -->
                    <div class="w-12 h-12 bg-white/20 dark:bg-primary/20 rounded-lg flex items-center justify-center backdrop-blur-sm border border-white/20 dark:border-primary/20 shadow-lg shadow-black/10 dark:shadow-primary/10 transition-colors duration-300">
                        <svg class="w-6 h-6 text-white dark:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-bold text-white mb-0 transition-colors duration-300">
                        HotelApp
                    </h2>
                </div>

                <p class="text-base text-white/80 dark:text-gray-400 max-w-md mx-auto leading-relaxed transition-colors duration-300">
                    Sistem manajemen reservasi hotel yang modern, mudah digunakan, dan efisien untuk operasional harian Anda.
                </p>
            </div>

            <!-- Dark Mode Toggler (Floating Bottom Right) -->
            <div class="absolute bottom-10 right-10 z-50">
                <button 
                    @click="darkMode = !darkMode" 
                    class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white shadow-lg hover:bg-opacity-90 transition-all duration-300 focus:outline-none"
                >
                    <!-- Sun Icon (Show in Dark Mode) -->
                    <span x-show="darkMode" class="animate-spin-slow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </span>
                    <!-- Moon Icon (Show in Light Mode) -->
                    <span x-show="!darkMode">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </span>
                </button>
            </div>
        </div>

    </div>
</body>
</html>
