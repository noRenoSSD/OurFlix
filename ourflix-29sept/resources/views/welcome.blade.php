@extends('layouts.app')

@section('title', 'Your Special Homepage')

@section('content')
    {{-- Hero Section --}}
    <header class="relative w-full h-screen flex items-center justify-center overflow-hidden"> {{-- Tambah overflow-hidden --}}
        
        {{-- Lapisan Gambar Latar Belakang --}}
        {{-- Pastikan nama file gambar sesuai dengan yang kamu miliki di public/images/ --}}
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat header-bg header-bg-1"
             style="background-image: url('{{ asset('images/bg_net.jpg') }}');"></div>
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat header-bg header-bg-2"
             style="background-image: url('{{ asset('images/bg_net2.jpg') }}');"></div>
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat header-bg header-bg-3"
             style="background-image: url('{{ asset('images/bg_net3.jpg') }}');"></div>

        {{-- Lapisan Gradien untuk Fade ke Kiri (z-index: 10) --}}
        {{-- Ini akan selalu berada di atas gambar-gambar yang bergeser --}}
        <div class="absolute inset-0 bg-gradient-to-r from-black from-10% via-black/60 to-transparent z-10"></div>
        
        {{-- Konten Teks (z-index: 20) --}}
        {{-- Ini akan selalu berada di atas gradien dan gambar --}}
        <div class="absolute bottom-20 left-20 right-20 text-white max-w-2xl z-20">
            <h1 class="text-6xl font-bold mb-4 text-shadow-lg">A Special Day for You, My Love</h1>
            <p class="text-xl mb-8 text-shadow-md">
                This is just a small gesture to celebrate our special day, 29 September.
                Hope you like this little corner of the internet, made just for us!
            </p>
            <div class="flex space-x-4">
                <a href="/our-favorites" class="bg-white text-black px-8 py-3 rounded-md text-xl font-semibold flex items-center hover:bg-opacity-80 transition duration-300">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832L14.445 10l-4.89-2.832z" clip-rule="evenodd"></path></svg>
                    Start Exploring
                </a>
                <a href="/secret-message" class="bg-gray-700 text-white px-8 py-3 rounded-md text-xl font-semibold flex items-center hover:bg-opacity-80 transition duration-300">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    Special Message
                </a>
            </div>
        </div>
    </header>

    {{-- Content Rows (Placeholder for Movies/Series) --}}
    <section class="py-16 px-8 bg-black">
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6">Handpicked Just For You</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                {{-- Contoh Movie Card 1 --}}
                <div class="relative group cursor-pointer">
                    <img src="https://source.unsplash.com/random/300x450?love-story1" alt="Movie Title" class="rounded-lg shadow-lg transform group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                        <span class="text-white text-xl font-semibold text-center px-2">Your Favorite Love Story</span>
                    </div>
                </div>
                {{-- Contoh Movie Card 2 --}}
                <div class="relative group cursor-pointer">
                    <img src="https://source.unsplash.com/random/300x450?romantic-comedy1" alt="Movie Title" class="rounded-lg shadow-lg transform group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                        <span class="text-white text-xl font-semibold text-center px-2">The One That Made You Laugh</span>
                    </div>
                </div>
                {{-- Contoh Movie Card 3 --}}
                <div class="relative group cursor-pointer">
                    <img src="https://source.unsplash.com/random/300x450?adventure-couple" alt="Movie Title" class="rounded-lg shadow-lg transform group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                        <span class="text-white text-xl font-semibold text-center px-2">Our First Adventure Together</span>
                    </div>
                </div>
                {{-- Tambahkan lebih banyak movie card di sini --}}
            </div>
        </section>
    </section>
@endsection