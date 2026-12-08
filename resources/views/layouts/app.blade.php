<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<title>@yield('title')</title>
</head>
<body>
<header>
<nav>
<a href="/home">Home</a>
<a href="/profiel">Profiel</a>
<a href="/projecten">Projecten</a>
<a href="/projecten/create">Project toevoegen</a>
</nav>
</header>
 
<main>
@yield('content')
</main>
 
<footer>
<h2>Gemaakt tijdens de lessen Laravel</h2>
</footer>
</body>
</html>