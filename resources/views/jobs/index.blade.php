@extends('layout')

@section('content')

<h1>Job List</h1>

@forelse($jobs as $job)
    <div>
        <h2>
            <a href="{{ url('/jobs/' . $job['id']) }}">
                {{ $job['title'] }}
            </a>
        </h2>
    </div>
    <hr>
@empty
    <p>No jobs available.</p>
@endforelse

@endsection