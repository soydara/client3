<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $site['name'] }}">
    <title>{{ $title }} // {{ $site['name'] }}</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
<header class="nav-wrap">
    <a class="logo" href="{{ route('home') }}"><i></i>{{ $site['name'] }}</a>
    <nav><a href="{{ route('home') }}">Home</a><a href="{{ route('posts.index') }}">Feed</a><span class="status"><i></i>Live</span></nav>
</header>

@yield('body')

<footer><div><span class="logo"><i></i>{{ $site['name'] }}</span><p>One portal. Independent creative source.</p></div><span>{{ $site['domain'] }}</span></footer>
</body>
</html>
