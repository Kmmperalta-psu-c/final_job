@extends('layout')

@section('content')

<h1>{{ $job['title'] }}</h1>

<p><strong>Salary:</strong> {{ $job['salary'] }}</p>
<p>{{ $job['description'] }}</p>

<a href="{{ url('/jobs') }}">Back to Job List</a>

@endsection