@extends('layouts.app')

@section('title', 'Our Future Plans')

@section('content')
    <h1 class="text-5xl font-bold text-red-600 mb-10 text-center">Our Future Plans</h1>

    <div class="max-w-3xl mx-auto text-lg leading-relaxed">
        <p class="mb-8 text-center">
            As beautiful as our past and present are, I'm even more excited for our future together.
            Here are just a few dreams and plans I have for us.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-gray-800 p-6 rounded-lg shadow-xl hover:bg-gray-700 transition duration-300">
                <h3 class="text-3xl font-semibold text-red-500 mb-4 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path></svg>
                    Travel More
                </h3>
                <ul class="list-disc list-inside text-gray-300 space-y-2">
                    <li>Visiting [Dream City/Country]</li>
                    <li>Road trip across [Area/Island]</li>
                    <li>Finding the best [Food Type] in the world</li>
                </ul>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg shadow-xl hover:bg-gray-700 transition duration-300">
                <h3 class="text-3xl font-semibold text-red-500 mb-4 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    New Experiences
                </h3>
                <ul class="list-disc list-inside text-gray-300 space-y-2">
                    <li>Trying a new hobby together (e.g., cooking class, painting)</li>
                    <li>Going to [Concert/Event]</li>
                    <li>Building our dream [something you both desire, e.g., library, garden]</li>
                </ul>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg shadow-xl hover:bg-gray-700 transition duration-300 col-span-1 md:col-span-2">
                <h3 class="text-3xl font-semibold text-red-500 mb-4 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path></svg>
                    Just Us
                </h3>
                <p class="text-gray-300">
                    Most importantly, I want to keep growing with you, supporting your dreams, and making every day
                    feel as special as today. More movie nights, more silly dances, more quiet moments, and a lifetime
                    of laughter.
                </p>
            </div>
        </div>
    </div>
@endsection