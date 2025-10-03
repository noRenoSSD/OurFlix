@extends('layouts.app')

@section('title', 'A Secret Message Just For You')

@section('content')
    <div class="max-w-3xl mx-auto bg-gray-900 p-10 rounded-lg shadow-2xl text-center border-2 border-red-700 animate-pulse-border">
        <h1 class="text-5xl font-bold text-red-600 mb-6 drop-shadow-lg">To My Dearest Love,</h1>

        <div class="text-xl leading-relaxed text-gray-300 mb-8">
            <p class="mb-4">
                If you're reading this, it means you've discovered the little secret I hid just for you.
                Every line, every pixel of this website, was made with you in mind.
            </p>
            <p class="mb-4">
                Thank you for being the most incredible person in my life. You bring so much joy, laughter,
                and love into my world. With you, every day feels like a celebration.
            </p>
            <p class="mb-4">
                I cherish every moment we've shared, from the silliest inside jokes to the deepest conversations.
                You inspire me, you challenge me, and you make me a better person.
            </p>
            <p class="mb-6">
                Happy 29 September, my love. This day, and every day with you, is a gift.
                I love you more than words can say.
            </p>
        </div>

        <p class="text-2xl font-semibold text-red-500">
            With all my heart,<br>
            [Your Name]
        </p>

        {{-- Tambahkan sedikit animasi agar lebih menarik --}}
        <style>
            @keyframes pulse-border {
                0% { border-color: #dc2626; }
                50% { border-color: #ef4444; }
                100% { border-color: #dc2626; }
            }
            .animate-pulse-border {
                animation: pulse-border 2s infinite alternate;
            }
        </style>
    </div>
@endsection