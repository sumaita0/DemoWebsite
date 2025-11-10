@extends('layouts.app')

@section('content')
<div class="container py-5" style="min-height: 80vh;">
    <h2 class="mb-3">{{ $service->title }}</h2>

    @if($service->icon)
        <img src="{{ asset('images/services/' . $service->icon) }}" 
             style="width:150px;height:150px;" 
             class="mb-3"
             alt="{{ $service->title }}">
    @endif

    <p>{{ $service->description }}</p>

    <div class="mt-4">
        <a href="{{ route('services.index') }}#services" class="btn btn-secondary me-2">Back to Services</a>
    </div>

    <hr>
    <h4 class="mt-4">Book This Service</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('bookings.store', $service->id) }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <button type="submit" class="btn text-white" style="background-color:#af2032;">Book Service</button>
    </form>
</div>
@endsection
