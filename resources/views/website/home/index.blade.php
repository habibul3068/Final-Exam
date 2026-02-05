@extends('website.master')

@section('title', 'Home - Training Centre')

@section('body')
    <!-- Hero Section -->
    <section class="hero-section py-5 mb-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold hero-title mb-4">Master New Skills With Expert Training</h1>
                    <p class="lead text-muted mb-5">Join thousands of students and professionals learning from industry experts. Flexible courses designed to fit your schedule and advance your career.</p>
                    <div class="d-grid d-md-flex justify-content-md-start gap-3">
                        <a href="{{ route('website.service') }}" class="btn btn-primary btn-lg px-5 shadow-sm">Explore Courses</a>
                        <a href="{{ route('website.about') }}" class="btn btn-outline-dark btn-lg px-5">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://img.freepik.com/free-vector/education-learning-concept-vector-illustration-flat-style-web-landing-page-banner-presentation-social-media-post-marketing-promotion-advertising-document_1150-51469.jpg" alt="Training Illustration" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light mb-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold h1">Why Choose Us?</h2>
                <div class="mx-auto bg-primary rounded" style="width: 60px; height: 4px;"></div>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 mx-auto mb-4" style="width: 70px; height: 70px;">
                            <i class="bi bi-person-badge text-primary fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Expert Tutors</h4>
                        <p class="text-muted mb-0">Learn from seasoned professionals with years of industry experience.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 mx-auto mb-4" style="width: 70px; height: 70px;">
                            <i class="bi bi-clock-history text-success fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Flexible Learning</h4>
                        <p class="text-muted mb-0">Study at your own pace with our flexible schedules and online resources.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 mx-auto mb-4" style="width: 70px; height: 70px;">
                            <i class="bi bi-patch-check text-info fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Certification</h4>
                        <p class="text-muted mb-0">Receive industry-recognized certificates upon completion of your courses.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Services Section -->
    <section class="py-5 mb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="fw-bold h1 mb-0">Featured Courses</h2>
                    <div class="bg-primary rounded mt-2" style="width: 60px; height: 4px;"></div>
                </div>
                <a href="{{ route('website.service') }}" class="btn btn-link text-decoration-none text-primary fw-bold">View All Services <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @forelse($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="position-relative">
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image text-muted fs-1"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-primary px-3 py-2 shadow-sm">${{ number_format($service->price, 2) }}</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-3">{{ $service->title }}</h5>
                            <p class="card-text text-muted mb-4">{{ Str::limit($service->short_description, 100) }}</p>
                            <div class="d-grid">
                                <a href="{{ route('website.service') }}" class="btn btn-outline-primary rounded-pill">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No courses currently featured.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-dark text-white rounded-5 mb-5 mx-3 mx-md-0 shadow-lg overflow-hidden position-relative">
        <div class="container py-4 position-relative z-1">
            <div class="row text-center justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-4">Ready to Start Your Journey?</h2>
                    <p class="lead mb-5 opacity-75">Sign up today and get access to our exclusive course materials and expert-led sessions.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 rounded-pill shadow">Get Started Now</a>
                </div>
            </div>
        </div>
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle at 70% 30%, #6366f1 0%, transparent 70%);"></div>
    </section>
@endsection
