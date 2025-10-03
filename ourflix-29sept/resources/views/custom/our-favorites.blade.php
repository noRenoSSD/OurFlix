@extends('layouts.app')

@section('title', 'Our Favorite Things')

@section('content')
    <h1 class="text-5xl font-bold text-red-600 mb-10 text-center">Our Favorite Things</h1>

    {{-- Bagian Makanan Favorit --}}
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-6 text-center text-white">Makanan Favorit Kita</h2>
        {{-- mx-auto dan max-w-4xl agar slider berada di tengah dan lebarnya tidak terlalu besar --}}
        <div class="swiper mySwiperFoods relative mx-auto max-w-4xl">
            <div class="swiper-wrapper">
                {{-- Contoh Makanan 1 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?food,fried-rice" alt="Nasi Goreng" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Nasi Goreng Gila</h3>
                            <p class="text-gray-400 text-sm mb-2">Selalu jadi penyelamat di kala lapar tengah malam. Wajib pake telur ceplok!</p>
                            <span class="text-red-500 text-xs font-medium">Street Food Wajib</span>
                        </div>
                    </div>
                </div>

                {{-- Contoh Makanan 2 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?food,sweet-pancake" alt="Martabak Manis" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Martabak Coklat Keju</h3>
                            <p class="text-gray-400 text-sm mb-2">Perdebatan tanpa akhir: tim garing di pinggir atau tim tebal di tengah?</p>
                            <span class="text-red-500 text-xs font-medium">Dessert Terbaik</span>
                        </div>
                    </div>
                </div>

                {{-- Contoh Makanan 3 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?food,chicken-satay" alt="Sate Ayam" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Sate Ayam</h3>
                            <p class="text-gray-400 text-sm mb-2">Aroma bakaran dan bumbu kacangnya tak terkalahkan.</p>
                            <span class="text-red-500 text-xs font-medium">Comfort Food</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tambahkan kelas unik untuk tombol navigasi ini --}}
            <div class="swiper-button-prev swiper-button-prev-foods text-red-500 !-left-4 !w-10 !h-10"></div>
            <div class="swiper-button-next swiper-button-next-foods text-red-500 !-right-4 !w-10 !h-10"></div>
        </div>
    </section>

    {{-- Bagian Warung Favorit --}}
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-6 text-center text-white">Warung & Kafe Langganan</h2>
        <div class="swiper mySwiperWarung relative mx-auto max-w-4xl">
            <div class="swiper-wrapper">
                {{-- Contoh Warung 1 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?coffee-shop,cozy" alt="Kedai Kopi" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Kedai Kopi Senja</h3>
                            <p class="text-gray-400 text-sm mb-2">Tempat kita menghabiskan sore sambil ngobrol ngalor-ngidul.</p>
                            <span class="text-red-500 text-xs font-medium">Tempat Nongkrong</span>
                        </div>
                    </div>
                </div>

                {{-- Contoh Warung 2 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?restaurant,meatball-soup" alt="Warung Bakso" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Bakso Pak Kumis</h3>
                            <p class="text-gray-400 text-sm mb-2">Kuah kaldunya yang hangat selalu bikin kangen kalau lagi hujan.</p>
                            <span class="text-red-500 text-xs font-medium">Penghangat Perut</span>
                        </div>
                    </div>
                </div>
                
                {{-- Contoh Warung 3 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?seafood-restaurant,beach" alt="Seafood Pinggir Pantai" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Seafood Pinggir Pantai</h3>
                            <p class="text-gray-400 text-sm mb-2">Makan cumi bakar sambil dengerin suara ombak. Sempurna!</p>
                            <span class="text-red-500 text-xs font-medium">Kencan Spesial</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tambahkan kelas unik untuk tombol navigasi ini --}}
            <div class="swiper-button-prev swiper-button-prev-warung text-red-500 !-left-4 !w-10 !h-10"></div>
            <div class="swiper-button-next swiper-button-next-warung text-red-500 !-right-4 !w-10 !h-10"></div>
        </div>
    </section>

    {{-- Bagian Tempat Favorit --}}
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-6 text-center text-white">Tempat Paling Berkesan</h2>
        <div class="swiper mySwiperPlaces relative mx-auto max-w-4xl">
            <div class="swiper-wrapper">
                {{-- Contoh Tempat 1 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?beach,sunset,couple" alt="Pantai" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Pantai Senja</h3>
                            <p class="text-gray-400 text-sm mb-2">Tempat kencan pertama kita dan saksi bisu sunset terbaik.</p>
                            <span class="text-red-500 text-xs font-medium">Romantis</span>
                        </div>
                    </div>
                </div>

                {{-- Contoh Tempat 2 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?city-park,bench" alt="Taman Kota" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Taman Kota</h3>
                            <p class="text-gray-400 text-sm mb-2">Cuma duduk-duduk di bangku taman sambil makan es krim, tapi selalu bahagia.</p>
                            <span class="text-red-500 text-xs font-medium">Sederhana & Manis</span>
                        </div>
                    </div>
                </div>

                {{-- Contoh Tempat 3 --}}
                <div class="swiper-slide flex justify-center py-4">
                    <div class="w-full max-w-xs bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <img src="https://source.unsplash.com/random/300x450?mountain,hiking,view" alt="Puncak Gunung" class="w-full h-auto object-cover rounded-t-lg">
                        <div class="p-4 text-center">
                            <h3 class="text-xl font-semibold mb-2 text-white">Bukit Bintang</h3>
                            <p class="text-gray-400 text-sm mb-2">Lelahnya mendaki terbayar lunas dengan pemandangan kota di malam hari.</p>
                            <span class="text-red-500 text-xs font-medium">Petualangan Kita</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tambahkan kelas unik untuk tombol navigasi ini --}}
            <div class="swiper-button-prev swiper-button-prev-places text-red-500 !-left-4 !w-10 !h-10"></div>
            <div class="swiper-button-next swiper-button-next-places text-red-500 !-right-4 !w-10 !h-10"></div>
        </div>
    </section>
@endsection