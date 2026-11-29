<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>
    <a href="{{ route('welcome') }}">Welcome</a>
    <a href="{{ route('tasks') }}">Tasks</a>
    <a href="{{ route('profile') }}">Profile</a>
    <a href="{{ route('about') }}">About</a>
    <hr>

    @yield('content')
</body>
</html>
