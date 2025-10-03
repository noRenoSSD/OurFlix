import './bootstrap';
// resources/js/app.js

import './bootstrap'; // Pastikan bootstrap.js Anda ada dan diimport
import Alpine from 'alpinejs'; // Jika Anda menggunakan Alpine.js di proyek Anda

window.Alpine = Alpine;
Alpine.start();

// --- IMPORT SWIPER.JS ---
import Swiper from 'swiper';
import 'swiper/css'; // Mengimpor CSS dasar Swiper
import 'swiper/css/navigation'; // Mengimpor CSS untuk tombol navigasi (panah)
// import 'swiper/css/pagination'; // Jika nanti ingin menggunakan pagination (titik-titik di bawah slider)

// Pastikan kode inisialisasi Swiper ini ada di dalam event listener DOMContentLoaded
// atau di file JS terpisah yang diimport oleh app.js
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi Swiper untuk bagian "Movies"
    new Swiper('.mySwiperMovies', {
        slidesPerView: 1, // Hanya tampilkan 1 slide pada satu waktu
        spaceBetween: 0, // Jarak antar slide. Bisa disesuaikan (misal 10 atau 20)
        centeredSlides: true, // Membuat slide yang aktif berada di tengah
        loop: true, // Agar slide bisa berputar terus (setelah slide terakhir akan kembali ke slide pertama)
        navigation: {
            nextEl: '.swiper-button-next-movies', // Class unik untuk tombol "next" pada slider movies
            prevEl: '.swiper-button-prev-movies', // Class unik untuk tombol "prev" pada slider movies
        },
        // Tambahkan ini agar Swiper bisa memperbarui layout-nya secara otomatis
        // ketika ada perubahan pada container atau konten di dalamnya
        observer: true,
        observeParents: true,
        // Jika ingin responsif (misal, di desktop tampil 3 slide, di mobile 1 slide),
        // Anda bisa uncomment dan sesuaikan bagian breakpoints ini:
        // breakpoints: {
        //     640: { // Ukuran layar <= 640px (mobile)
        //         slidesPerView: 1,
        //         spaceBetween: 20,
        //     },
        //     768: { // Ukuran layar <= 768px (tablet)
        //         slidesPerView: 1,
        //         spaceBetween: 30,
        //     },
        // },
    });

    // Inisialisasi Swiper untuk bagian "Series"
    new Swiper('.mySwiperSeries', {
        slidesPerView: 1,
        spaceBetween: 0,
        centeredSlides: true,
        loop: true,
        navigation: {
            nextEl: '.swiper-button-next-series', // Class unik untuk tombol "next" pada slider series
            prevEl: '.swiper-button-prev-series', // Class unik untuk tombol "prev" pada slider series
        },
        observer: true,
        observeParents: true,
    });
});