@extends('frontend.layouts.app')

@section('title', 'Register Now')

@section('content')

<div class="container mx-auto px-4 py-10 max-w-md">
	<h1 class="text-2xl font-bold mb-6 text-center ">Create an Account</h1>
	<form method="POST" action="{{route('register')}}" class="bg-white p-6 rounded-xl shadow-lg space-y-4">
		@csrf

		<div>
			<input type="text" name="name" value="{{old('name')}}" placeholder="full name"  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ">

			@error('name')
			   <p class="text-red-500 text-sm mt-1">{{$message}}</p>
			@enderror
		</div>


		<div>
			<input type="email" name="email" value="{{old('email')}}" placeholder="Email Address"  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

			@error('email')
			<p class="text-red-500 text-sm mt-1 ">{{$message}}</p>
			@enderror

		</div>


		<div>
			<input type="password" name="password" placeholder="password"   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

			@error('password')
				<p class="text-red-500 text-sm mt-1">{{$message}}</p>
			@enderror

		</div>

		<div>
			<input type="password" name="password_confirmation" placeholder="Confirm password"  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
		</div>

		    @include('frontend.includes.recaptcha')
		 
		    @error('g-recaptcha-response')
		      <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
		    @enderror

		<button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition">Register
		</button>

		<p class="text-center text-gray-600 text-sm mt-4">
			Already have an account?
			<a href="{{route('login')}}"class="text-blue-600 hover:underline ">
			</a>
		</p>
	</form>
</div>




@endsection