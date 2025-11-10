@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section id="hero" class="d-flex flex-column justify-content-center align-items-center text-white fade-slide"
         style="height: 80vh; background: url('{{ asset('/images/bg.jpg') }}') no-repeat center center; background-size: cover; margin-top: 0;">
    <a href="#services" class="btn btn-primary btn-lg mt-7" style="background-color:#af2032; border-color:#af2032;">
        Our Services
    </a>
</section>

<!-- Services Section overlapping hero -->
<section id="services" class="position-relative scroll-fade" style="margin-top: -200px; z-index: 2;">
    <div class="container bg-white rounded shadow p-4">
        <div class="row g-3">
            @forelse($services as $service)
            <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none">
                    <div class="flex shadow-sm h-100 text-center p-2 hover-zoom service-btn">
                        @if($service->icon)
                            <img src="{{ asset('images/services/' . $service->icon) }}" 
                                 class="mx-auto my-1" 
                                 style="width: 68px; height: 68px;" 
                                 alt="{{ $service->title }}">
                        @endif
                        <div class="flex-body p-2">
                            <h6 class="flex-title mb-1 text-dark">
                                {{ $service->title }}
                            </h6>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <p class="text-center text-muted">No services available yet.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Features Boxes -->
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/support.png') }}" alt="Support 24/7" style="width:50px; height:50px;" class="me-2">
                    <span>Support 24/7</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/days.png') }}" alt="30 days warranty" style="width:48px; height:48px;" class="me-2">
                    <span>30 days warranty</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/commited.png') }}" alt="100% time committed" style="width:48px; height:48px;" class="me-2">
                    <span>100% time committed</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/quality.png') }}" alt="Quality Service" style="width:48px; height:48px;" class="me-2">
                    <span>Quality Service</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Promotions Modal -->
<div class="text-center my-4">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promotionsModal" style="background-color:#af2032; border-color:#af4000;">
        View Promotions & Features
    </button>
</div>

<div class="modal fade" id="promotionsModal" tabindex="-1" aria-labelledby="promotionsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#af2032; color:white;">
        <h5 class="modal-title" id="promotionsModalLabel">Promotions & Features</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <ul class="list-unstyled">
            <li>Home Deep Cleaning Service</li>
            <li>AC Foam Wash: 999 BDT</li>
            <li>Professional Air Conditioning Service in Dhaka</li>
            <li>Service guarantees: 30 days warranty, 100% time commitment, quality service</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Blog Video Slider -->
<section id="blog-slider" class="py-5 bg-light">
    <div class="container">
        <h3 class="mb-4 text-center" style="background-color:#af2032; color:white; display:inline-block; padding:5px 15px; border-radius:5px;">Blogs</h3>

        <div id="blogCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($blogs->chunk(3) as $chunkIndex => $blogChunk)
                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                    <div class="row g-3">
                        @foreach($blogChunk as $blog)
                        @php
                            preg_match("/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/", $blog->link, $matches);
                            $videoId = $matches[1] ?? null;
                            $thumbnail = $videoId ? "https://img.youtube.com/vi/$videoId/hqdefault.jpg" : '';
                        @endphp
                        <div class="col-12 col-md-4">
                            <div class="card h-100 shadow-sm">
                                @if($videoId)
                                <a href="{{ $blog->link }}" target="_blank">
                                    <img src="{{ $thumbnail }}" class="card-img-top" alt="{{ $blog->title }}">
                                </a>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $blog->title }}</h6>
                                    @if(isset($blog->excerpt))
                                    <p class="card-text text-truncate">{{ $blog->excerpt }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#blogCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#blogCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<!-- Contact & Support -->
<section id="contact-support" class="py-5 scroll-fade">
    <div class="container">
        <h3 class="mb-3 text-center">Contact & Support</h3>
        <ul class="list-unstyled text-center">
            <li><strong>Phone:</strong> 09647 600 400</li>
            <li><strong>Options:</strong> <a href="#">Get a quote</a>, <a href="{{ route('login') }}">Sign In</a>, <a href="{{ route('register') }}">Sign Up</a></li>
            <li><strong>Customer support:</strong> 24/7</li>
        </ul>
    </div>
</section>

<!-- Shopping & Services Offered -->
<section id="services-offered" class="py-5 bg-light scroll-fade">
    <div class="container">
        <h3 class="mb-3 text-center">Shopping & Services</h3>
        <p class="text-center"><strong>Cart:</strong> 0 items</p>
        <ul class="list-unstyled text-center">
            <li>AC Service, AC Shifting, AC Cooling Problem</li>
            <li>Home Cleaning, Tank Cleaning, Electrical Service</li>
            <li>Home Appliance, CCTV Service, Carpenter, Plumbing, Painter</li>
            <li>Laptop & Desktop, Lift & Generator, Combo Offer</li>
        </ul>
    </div>
</section>

<!-- Company Info -->
<section id="company-info" class="py-5 scroll-fade">
    <div class="container text-center">
        <h3 class="mb-3">Company Information</h3>
        <p><strong>Address:</strong> Technohaven Tower (3rd Floor), Plot-3, Road 2, Sadek Hossain Khoka Rd, Motijheel, Dhaka</p>
        <ul class="list-inline mb-3">
            <li class="list-inline-item"><a href="#">About Us</a></li>
            <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
            <li class="list-inline-item"><a href="#">Terms & Conditions</a></li>
            <li class="list-inline-item"><a href="#">Contact Us</a></li>
        </ul>
        <form class="mx-auto" style="max-width: 400px;">
            <div class="input-group">
                <input type="email" class="form-control" placeholder="Subscribe to our newsletter">
                <button class="btn btn-primary" type="submit">Subscribe</button>
            </div>
        </form>
    </div>
</section>

<!-- Styles & Scripts -->
<style>
@keyframes fadeSlide {
  0% { opacity: 0; transform: translateY(30px); }
  100% { opacity: 1; transform: translateY(0); }
}
.fade-slide { animation: fadeSlide 1.2s ease-out forwards; }
.hover-zoom { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-zoom:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.scroll-fade { opacity: 0; transform: translateY(40px); transition: all 1s ease-out; }
.scroll-fade.visible { opacity: 1; transform: translateY(0); }
#blog-slider .card-img-top { object-fit: cover; height: 180px; }
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const faders = document.querySelectorAll(".scroll-fade");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("visible");
    });
  }, { threshold: 0.2 });
  faders.forEach(el => observer.observe(el));
});
</script>

@endsection
