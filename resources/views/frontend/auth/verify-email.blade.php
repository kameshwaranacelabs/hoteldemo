@extends('frontend.layouts.app')

@section('title','Verify Your Email')

@section('content')

<div class="container mx-auto px-4 py-10 max-w-md ">
	<div class="bg-white p-6 rounded-lg shadow text-center">
		<h2 class="text-lg font-semibold mb-4">Verify Your Email</h2>
			<p class="mb-4">A verification link has been sent to <strong>{{ auth()->user()->email }}</strong>please click the link in that email to verify your account.</p>

			@if(session('status') === 'verification-link-sent')
			<p class="text-sm text-green-600 mb-4">A new verification link has been sent to your email address.</p>
			@endif

			<form method="POST" action="{{ route('verification.send') }}">
			    @csrf
			    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
			        Resend verification email
			    </button>
		    </form>
		</div>
	</div>

@endsection