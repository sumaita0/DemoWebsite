<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <!-- Logo instead of text -->
        <a class="navbar-brand" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Mistrivai Logo" style="height:80px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link fw-semibold" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#contact-support">Contact</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#company-info">About</a></li>

                <!-- Cart Icon -->
                <li class="nav-item position-relative me-3">
                    <a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart fs-5"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </li>

                @guest
                    <li class="nav-item ms-auto me-2">
                        <a class="nav-link fw-semibold text-white px-3 py-1 rounded" 
                           style="background-color:#af2032;" 
                           href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-white px-3 py-1 rounded" 
                           style="background-color:#af2032;" 
                           href="{{ route('register') }}">
                            Register
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown ms-auto">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
