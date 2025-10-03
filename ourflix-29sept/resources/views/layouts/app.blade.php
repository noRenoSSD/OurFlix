<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>OurFlix: 29 Sept Edition - @yield('title', 'Welcome')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Roboto', sans-serif;
            }
            /* Custom text-shadow utility classes */
            .text-shadow-sm { text-shadow: 0 1px 2px rgba(0, 0, 0, 0.4); }
            .text-shadow-md { text-shadow: 0 3px 6px rgba(0, 0, 0, 0.6); }
            .text-shadow-lg { text-shadow: 0 5px 10px rgba(0, 0, 0, 0.7); }

            /* Animasi Fade In untuk Konten Utama */
            @keyframes fadeIn {
                0% { opacity: 0; }
                100% { opacity: 1; }
            }

            .fade-in-content {
                animation: fadeIn 1s ease-out forwards; /* Durasi 1 detik, easing, dan tetap di kondisi akhir */
            }

            /* --- Animasi Background Slideshow (GESER) --- */
            @keyframes slideshow {
                /* Fase Gambar Aktif */
                0% { opacity: 0; transform: translateX(100%); } /* Mulai dari kanan, tidak terlihat */
                2% { opacity: 1; transform: translateX(0%); } /* Cepat muncul & geser ke tengah */
                31% { opacity: 1; transform: translateX(0%); } /* Tetap di tengah & terlihat */
                33% { opacity: 0; transform: translateX(-10%); } /* Geser keluar ke kiri & memudar */

                /* Fase Gambar Tidak Aktif (Menunggu giliran/sudah lewat) */
                100% { opacity: 0; transform: translateX(-10%); } /* Tetap tidak terlihat & di posisi akhir geser */
            }

            .header-bg {
                opacity: 0; /* Semua gambar mulai dari tidak terlihat */
                animation: slideshow 15s ease-in-out infinite; /* Total siklus 15 detik, berulang, easing lebih halus */
            }

            .header-bg-1 {
                animation-delay: 0s; /* Mulai dari awal siklus */
            }

            .header-bg-2 {
                animation-delay: 5s; /* Mulai 5 detik setelah siklus dimulai */
            }

            .header-bg-3 {
                animation-delay: 10s; /* Mulai 10 detik setelah siklus dimulai */
            }
            /* --- Akhir Animasi Background Slideshow --- */

        </style>
    </head>
    <body class="bg-black text-white antialiased">

        {{-- Navbar --}}
        <nav class="fixed top-0 left-0 w-full z-50 py-4 px-8 flex items-center justify-between
                    {{ request()->is('/') || request()->is('home') ? 'bg-transparent' : 'bg-black bg-opacity-80' }}
                    transition-colors duration-300">
            <div class="flex items-center">
                <a href="/" class="text-red-600 text-4xl font-bold mr-8">OurFlix</a>
                <ul class="flex space-x-6 text-lg">
                    <li><a href="/" class="hover:text-red-600 transition duration-300">Home</a></li>
                    <li><a href="/our-favorites" class="hover:text-red-600 transition duration-300">Our Favorites</a></li>
                    <li><a href="/our-journey" class="hover:text-red-600 transition duration-300">Our Journey</a></li>
                    <li><a href="/future-plans" class="hover:text-red-600 transition duration-300">Future Plans</a></li>
                    <li><a href="/photo-gallery" class="hover:text-red-600 transition duration-300">Photo Gallery</a></li>
                </ul>
            </div>
            <div>
                <a href="/secret-message" class="ml-4 text-white text-lg hover:text-red-600 transition duration-300">❤️ Secret Message</a>
            </div>
        </nav>

        {{-- main content ini sekarang diatur padding atasnya saja, tidak lagi ada pt-24 di dalamnya--}}
        <main class="min-h-screen fade-in-content">
            @yield('content')
        </main>

        <footer class="bg-black py-8 text-center text-gray-500">
            <p>&copy; 2029 OurFlix: 29 Sept Edition. Made with ❤️ for you.</p>
        </footer>

    </body>
</html>