@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<h1>Profile</h1>

<p>Username: {{ $user->username }}</p>
<p>Full Name: {{ $user->full_name }}</p>
<p>Email: {{ $user->email }}</p>
@endsection
