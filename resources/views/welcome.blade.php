@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<h1>Tasks for Today</h1>

@foreach ($tasks as $task)
    <p>
        {{ $task->title }} - {{ $task->status }} - {{ $task->task_date->format('Y-m-d') }}
    </p>
@endforeach
@endsection
