@extends('website.master')

@section('title', 'Services - Training Centre')

@section('body')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5 py-5 bg-white rounded-4 shadow-sm">
            <h1 class="display-4 fw-bold hero-title">Our Services</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Explore our comprehensive range of professional training courses designed to give you the skills you need for today's jobs.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        @forelse($services as $service)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <div class="position-relative">
                    @if($service->image)
                        <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->title }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-primary px-3 py-2 shadow-sm fs-6">${{ number_format($service->price, 2) }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 small fw-bold">Professional Course</span>
                    </div>
                    <h4 class="card-title fw-bold mb-3">{{ $service->title }}</h4>
                    <p class="card-text text-muted mb-4">{{ $service->short_description }}</p>
                    
                    <div class="pt-3 border-top mt-auto">
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span><i class="bi bi-clock me-1"></i> Self-paced</span>
                            <span><i class="bi bi-people me-1"></i> 5k+ Students</span>
                        </div>
                        <div class="d-grid">
                            <a href="#" class="btn btn-primary">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-md-12 text-center py-5">
            <div class="bg-white p-5 rounded-4 shadow-sm">
                <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                <h3 class="fw-bold">No Services Found</h3>
                <p class="text-muted">We couldn't find any services at the moment. Please check back later.</p>
                <a href="{{ route('website.home') }}" class="btn btn-primary mt-3">Back to Home</a>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection


