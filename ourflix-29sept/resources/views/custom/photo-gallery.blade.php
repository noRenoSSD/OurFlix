@extends('layouts.app')

@section('title', 'Our Photo Gallery')

@section('content')
    <h1 class="text-5xl font-bold text-red-600 mb-10 text-center">Our Photo Gallery</h1>

    <p class="mb-8 text-center text-lg max-w-2xl mx-auto">
        A collection of our precious moments, captured through lenses and cherished in our hearts.
        Each photo tells a story of laughter, love, and unforgettable memories.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        {{-- Ganti src dengan path gambar kamu di public/images --}}
        <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg">
            <img src="{{ asset('images/photo1.jpg') }}" alt="Our Memory 1" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black via-black/70 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <p class="text-white text-sm">Our first trip to the beach, so much fun!</p>
            </div>
        </div>

        <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg">
            <img src="{{ asset('images/photo2.jpg') }}" alt="Our Memory 2" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black via-black/70 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <p class="text-white text-sm">That silly moment during our cooking experiment.</p>
            </div>
        </div>

        <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg">
            <img src="{{ asset('images/photo3.jpg') }}" alt="Our Memory 3" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black via-black/70 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <p class="text-white text-sm">Just a random Tuesday, but I love this candid shot.</p>
            </div>
        </div>

        <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg">
            <img src="{{ asset('images/photo4.jpg') }}" alt="Our Memory 4" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black via-black/70 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <p class="text-white text-sm">That special night out, you looked amazing!</p>
            </div>
        </div>

        {{-- Tambahkan lebih banyak gambar di sini --}}
    </div>
@endsection