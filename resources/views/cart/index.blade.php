@extends('layouts.app')

@section('content')
<div class="container py-5" style="min-height: 80vh;">
    <h2 class="mb-4">Your Cart</h2>

    @if($services->count() > 0)
        <ul class="list-group mb-3">
            @foreach($services as $service)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $service->title }}
                    <form action="{{ route('cart.remove', $service->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-danger">Remove</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            <button class="btn btn-danger">Clear Cart</button>
        </form>
    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
