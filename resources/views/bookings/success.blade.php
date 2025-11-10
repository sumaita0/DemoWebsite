@extends('layouts.app')

@section('content')
<div class="container py-5 text-center" style="min-height: 80vh;">
    <h2 class="text-success mb-3">Booking Successful!</h2>
    <p>Your service has been added to the cart.</p>
    <a href="{{ route('cart.index') }}" class="btn btn-primary mt-3">Go to Cart</a>
    <a href="{{ route('services.index') }}" class="btn btn-secondary mt-3">Back to Services</a>
</div>
@endsection
