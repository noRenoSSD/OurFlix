@extends('layouts.app')

@section('title', 'Our Journey So Far')

@section('content')
    <h1 class="text-5xl font-bold text-red-600 mb-10 text-center">Our Journey So Far</h1>

    <div class="max-w-4xl mx-auto text-lg leading-relaxed">
        <p class="mb-6">
            From the moment our paths crossed, every day has been an adventure. This timeline is just a small peek
            into the beautiful memories we've created together. Each date, each event, holds a special place in my heart.
        </p>

        <div class="relative border-l-4 border-red-600 pl-8 ml-4">
            <div class="mb-8 relative">
                <div class="absolute w-4 h-4 bg-red-600 rounded-full -left-10 top-1.5 border-4 border-black"></div>
                <h3 class="text-2xl font-semibold mb-2">29 September 20XX - The Day We Met</h3>
                <p class="text-gray-300">
                    The day our story officially began. I remember feeling a spark, something truly special.
                    It was clear from the start that you were different.
                </p>
            </div>

            <div class="mb-8 relative">
                <div class="absolute w-4 h-4 bg-red-600 rounded-full -left-10 top-1.5 border-4 border-black"></div>
                <h3 class="text-2xl font-semibold mb-2">XX Oktober 20XX - Our First Date</h3>
                <p class="text-gray-300">
                    That cozy little cafe, the endless conversations, and realizing how much we had in common.
                    Time just flew by!
                </p>
            </div>

            <div class="mb-8 relative">
                <div class="absolute w-4 h-4 bg-red-600 rounded-full -left-10 top-1.5 border-4 border-black"></div>
                <h3 class="text-2xl font-semibold mb-2">XX Desember 20XX - First Holiday Together</h3>
                <p class="text-gray-300">
                    Exploring that new city/town with you was unforgettable. Every laugh, every new discovery,
                    made me fall for you even more.
                </p>
            </div>

            <div class="mb-8 relative">
                <div class="absolute w-4 h-4 bg-red-600 rounded-full -left-10 top-1.5 border-4 border-black"></div>
                <h3 class="text-2xl font-semibold mb-2">Hari Ini! - 29 September Edition</h3>
                <p class="text-gray-300">
                    And here we are, celebrating another milestone! Every day with you is a gift, and I'm so grateful
                    for all the beautiful memories we've made. Happy 29 September, my love!
                </p>
            </div>

            <section class="mt-12 text-center">
                <h2 class="text-3xl font-bold mb-6">Our Moments in Motion</h2>
                <div class="w-full max-w-4xl mx-auto aspect-video"> {{-- aspect-video membuat rasio 16:9 --}}
                    <iframe
                        class="w-full h-full rounded-lg shadow-xl"
                        src="https://www.youtube.com/embed/YOUR_YOUTUBE_VIDEO_ID" {{-- Ganti dengan ID video YouTube kamu --}}
                        title="Our Special Compilation"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>
                <p class="text-gray-400 mt-4">A short collection of our happiest memories.</p>
            </section>

        </div>
    </div>
@endsection