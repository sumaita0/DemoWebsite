@extends('layouts.app')

@section('content')
<div class="container py-5" style="min-height: 80vh;">
    <h2>Book: {{ $service->title }}</h2>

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
        <button class="btn text-white" style="background-color:#af2032;">Book Service</button>
    </form>
</div>
@endsection
