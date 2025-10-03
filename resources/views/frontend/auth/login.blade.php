@extends('frontend.layouts.app')

@section('title','Login')

@section('content')
<div class="container mx-auto px-4 py-10 max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>

    <form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded-xl shadow-lg space-y-2">
        @csrf


        <div class="flex flex-col">
            <input
                type="email"
                name="email"
                placeholder="Email"
                value="{{ old('email') }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                autocomplete="email"
            >
           
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col">
            <input
                type="password"
                name="password"
                placeholder="Password"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                autocomplete="current-password"
            >
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

            @include('frontend.includes.recaptcha')
         
            @error('g-recaptcha-response')
              <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

        <div>
            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                Login
            </button>
        </div>

    </form>
</div>
@endsection
