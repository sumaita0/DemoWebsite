<div style="background-color:#af2032;" class="text-white py-2">

    <div class="container d-flex justify-content-between align-items-center">
        
        <!-- Search Box -->
        <form action="{{ route('services.search') }}" method="GET" class="d-flex flex-grow-1 me-3 position-relative">
            <input type="text" name="query" class="form-control rounded-pill pe-5" placeholder="Search for a service..." required>
            <button type="submit" class="btn btn-light position-absolute end-0 top-0 rounded-pill h-100 px-3">Search</button>
        </form>

        <!-- Contact Info -->
        <div>
            <span><strong>Phone:</strong> 09647 600 400</span>
        </div>
        
    </div>
</div>
