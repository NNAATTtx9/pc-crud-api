<!DOCTYPE html>
<html lang='en'>
<head>
	<meta charset = 'UTF-8'>
	<meta name='viewpoint' content=width='device-width', initial-scale='1'>
	<title>@yield('title', 'Admin')</title>
	<link rel='stylsheet' href="{{ assets('/resources/css/bootstrap.min.css') }}">
</head>
<body>
	<nav class = 'navbar navbar-expand navbar-dark bg-dark'>
		<div class='container'>
			<a class='navbar-brand' href="{{ url('/admin/booth-staff') }}">Challenge Admin</a>
			<div class='navbar-nav'>
				<a class='navbar-link' href="{{ url('/admin/booth-staff') }}">Booth Staff</a>
			</div>
		</div>
	</nav>
<main>
	@if(session('success'))
		<div class='alert alert-success'>{{ session('success')}}</div>
	@endif
	@yield('content')
</main>
</body>
</html>
