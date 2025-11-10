@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section id="hero" class="d-flex flex-column justify-content-center align-items-center text-white"
         style="height: 50vh; background: url('{{ asset('/images/bg.jpg') }}') no-repeat center center; background-size: cover;">
    <h1 class="mb-3">Our Services</h1>

    <!-- Search Form -->
    
</section>

<!-- Services Section -->
<section id="services" class="position-relative" style="margin-top: -80px; z-index: 2;">
    <div class="container bg-white rounded shadow p-4">
        <h2 class="text-center mb-4">All Services</h2>
        <div class="row g-3">
            @foreach($services as $service)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100 text-center p-2">
                        @if($service->icon)
                            <img src="{{ asset('images/services/' . $service->icon) }}" class="mx-auto my-2" style="width:48px;height:48px;" alt="{{ $service->title }}">
                        @endif
                        <div class="card-body p-2">
                            <h6 class="card-title mb-1">
                                <a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none text-dark">
                                    {{ $service->title }}
                                </a>
                            </h6>
                            <p class="card-text small mb-0">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
