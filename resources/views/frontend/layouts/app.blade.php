<!Doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title','Hoteldemo')</title>

	@vite(['resources/css/app.css', 'resources/js/app.js'])

	@stack('styles')

</head>
<body class="bg-gray-50 text-gray-900 font-sans">

	@include('frontend.partials.header')

	<main class="min-h-screen">
		@yield('content')
	</main>

	@include('frontend.partials.footer')


	@stack('scripts')

</body>
</html>