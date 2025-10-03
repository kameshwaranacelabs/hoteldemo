@extends('frontend.layouts.app')

@section('title','Hotel Demos')

@section('content')

<div class="container mx-auto px-4 py-10">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">


            <div class="relative">
                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Kam Hotel" 
                     class="w-full h-56 object-cover">

                <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow-md">
                    Featured
                </span>
            </div>


            <div class="p-5">
                <h3 class="text-lg font-bold text-gray-800">Kam Hotel</h3>

                <p class="text-sm text-gray-500 mt-1 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-4 h-4 mr-1 text-red-500" 
                         fill="none" 
                         viewBox="0 0 24 24" 
                         stroke="currentColor">
                        <path stroke-linecap="round" 
                              stroke-linejoin="round" 
                              stroke-width="2"
                              d="M12 11c0 1.657-1.343 3-3 3S6 12.657 6 11s1.343-3 3-3 3 1.343 3 3zm0 0c0 4-6 7-6 7h12s-6-3-6-7z" />
                    </svg>
                    Madurai, India
                </p>


                <div class="flex items-center mt-2">
                    @for ($i=0;$i<5;$i++)
                        <svg class="w-4 h-4 text-yellow-400" 
                             fill="currentColor" 
                             viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09L5.82 12 1 7.91l6.09-.89L10 2l2.91 5.02 6.09.89L14.18 12l1.698 6.09z" />
                        </svg>
                    @endfor
                    <span class="ml-2 text-sm text-gray-600">(120 reviews)</span>
                </div>


                <div class="mt-4 flex items-center justify-between">
                    <span class="text-xl font-bold text-gray-900">
                        ₹5,499 <span class="text-sm text-gray-500">/night</span>
                    </span>
                    <a href="#" 
                       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors duration-300">
                        Book Now
                    </a>
                </div>
            </div>
        </div>


        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Sunrise Resort" 
                     class="w-full h-56 object-cover">
                <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow-md">
                    New
                </span>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold text-gray-800">Sunrise Resort</h3>
                <p class="text-sm text-gray-500 mt-1 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-4 h-4 mr-1 text-red-500" 
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" 
                              stroke-linejoin="round" 
                              stroke-width="2"
                              d="M12 11c0 1.657-1.343 3-3 3S6 12.657 6 11s1.343-3 3-3 3 1.343 3 3zm0 0c0 4-6 7-6 7h12s-6-3-6-7z" />
                    </svg>
                    Goa, India
                </p>
                <div class="flex items-center mt-2">
                    @for ($i=0;$i<4;$i++)
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09L5.82 12 1 7.91l6.09-.89L10 2l2.91 5.02 6.09.89L14.18 12l1.698 6.09z" />
                        </svg>
                    @endfor
                    <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09L5.82 12 1 7.91l6.09-.89L10 2l2.91 5.02 6.09.89L14.18 12l1.698 6.09z" />
                    </svg>
                    <span class="ml-2 text-sm text-gray-600">(85 reviews)</span>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-xl font-bold text-gray-900">₹3,999 <span class="text-sm text-gray-500">/night</span></span>
                    <a href="#" class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors duration-300">
                        Book Now
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
