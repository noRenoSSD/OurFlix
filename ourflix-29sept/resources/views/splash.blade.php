<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OurFlix Loading...</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap" rel="stylesheet">

    {{-- Penting: Sakura.js dimuat di sini agar tersedia saat CSS/JS lain berjalan --}}
    <script src="https://cdn.jsdelivr.net/npm/sakura.js@1.1.0/lib/sakura.min.js"></script>

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            overflow: hidden; /* Mencegah scroll saat animasi */
            background-color: #000; /* Pastikan latar belakang hitam pekat */
            position: relative; /* Penting untuk positioning kelopak bunga */
        }

        /* Container untuk logo dan teks, agar bisa kita posisikan bersama */
        .splash-container {
            position: relative;
            text-align: center;
            opacity: 1; /* Mulai terlihat */
            /* Animasi fade out ke kiri untuk seluruh container */
            animation: fadeOutLeft 0.7s ease-in forwards; /* Durasi lebih singkat (0.7s) untuk lebih kencang */
            animation-delay: 4.8s; /* Mulai fade out setelah animasi logo/teks selesai */
            z-index: 10; /* Pastikan di atas kelopak bunga */
        }

        /* Animasi untuk OurFlix */
        @keyframes fadeInScaleSlow {
            0% { opacity: 0; transform: scale(0.6); filter: blur(5px); }
            50% { opacity: 1; transform: scale(1.1); filter: blur(0px); }
            100% { opacity: 1; transform: scale(1); filter: blur(0px); }
        }

        /* Animasi untuk 29 Sept Edition */
        @keyframes slideUpFadeIn {
            0% { opacity: 0; transform: translateY(100px); }
            50% { opacity: 0.5; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Animasi Fade Out ke Kiri untuk seluruh container */
        @keyframes fadeOutLeft {
            0% { opacity: 1; transform: translateX(0); }
            100% { opacity: 0; transform: translateX(-100vw); display: none; } /* Geser ke kiri dan menghilang */
        }

        .ourflix-logo {
            color: #e50914; /* Warna merah Netflix */
            font-size: 7rem; /* Ukuran font lebih besar */
            font-weight: 900; /* Lebih tebal */
            text-shadow: 0 0 15px rgba(229, 9, 20, 0.7); /* Efek glow */
            animation: fadeInScaleSlow 2.5s ease-out forwards; /* Durasi lebih panjang */
            animation-delay: 1.0s; /* Mulai lebih lambat */
            opacity: 0; /* Mulai dari tidak terlihat */
            display: block; /* Agar teks selanjutnya di baris baru */
            margin-bottom: 0.5rem; /* Sedikit jarak */
        }

        .edition-text {
            color: #ffffff; /* Warna putih */
            font-size: 2.5rem; /* Ukuran teks edisi */
            font-weight: 400; /* Lebih ringan */
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.5); /* Efek glow halus */
            animation: slideUpFadeIn 1.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; /* Efek kurva animasi */
            animation-delay: 3.0s; /* Mulai setelah logo OurFlix hampir selesai */
            opacity: 0; /* Mulai dari tidak terlihat */
            letter-spacing: 2px; /* Jarak antar huruf */
        }
    </style>
</head>
<body class="bg-black flex items-center justify-center min-h-screen">

    <div class="splash-container">
        <h1 class="ourflix-logo">OurFlix</h1>
        <p class="edition-text">29 SEPT EDITION</p>
    </div>

    <script>
        // Inisialisasi Sakura.js
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                new Sakura('body', { // 'body' agar kelopak bunga jatuh di seluruh layar
                    fallSpeed: 1.5, // Kecepatan jatuh (ditingkatkan sedikit)
                    maxSize: 20,  // Ukuran kelopak bunga maksimum (ditingkatkan)
                    minSize: 10,   // Ukuran kelopak bunga minimum (ditingkatkan)
                    colors: [    // Warna kelopak bunga
                        { r: 255, g: 192, b: 203, a: 0.8 }, // Pink muda
                        { r: 255, g: 228, b: 225, a: 0.7 }, // Blossom pink
                        { r: 255, g: 105, b: 180, a: 0.9 }  // Hot pink
                    ],
                    gradientColorStart: 'rgba(255, 192, 203, 0.8)',
                    gradientColorEnd: 'rgba(255, 105, 180, 0.9)'
                });
            }, 1000); // Mulai kelopak bunga setelah 1 detik splash screen muncul
        });

        // Durasi total animasi logo dan teks sebelum fade out dimulai
        const contentAnimationEnd = 4800; // 4.8 detik (Teks berakhir di sini)

        // Durasi animasi fade out itu sendiri
        const fadeOutDuration = 700; // 0.7 detik untuk fade out ke kiri

        // Total durasi sebelum redirect = durasi animasi konten + durasi fade out + sedikit jeda tambahan
        const totalAnimationDuration = contentAnimationEnd + fadeOutDuration + 200; // Sekitar 5.7 detik

        // Atur timeout untuk redirect setelah animasi splash selesai sepenuhnya
        setTimeout(() => {
            window.location.href = '/home'; // Pastikan ini mengarah ke rute halaman utama kamu
        }, totalAnimationDuration);
    </script>
</body>
</html>