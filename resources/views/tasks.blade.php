@extends('layouts.app')

@section('title', 'Task List')

@section('content')
<h1>Full Task List</h1>

@foreach ($tasks as $task)
    <p>
        {{ $task->title }} - {{ $task->status }} - {{ $task->task_date->format('Y-m-d') }}
    </p>
@endforeach
@endsection
