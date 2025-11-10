@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <a href="{{ route('home') }}" class="btn btn-outline-secondary mb-3">← Back</a>

  <div class="card shadow-sm">
    <div class="card-body">
      <h2>{{ $service->title }}</h2>
      <img src="{{ asset('images/'.$service->icon) }}" class="my-3" alt="{{ $service->title }}" width="150">
      <p>{{ $service->description }}</p>
    </div>
  </div>
</div>
@endsection
