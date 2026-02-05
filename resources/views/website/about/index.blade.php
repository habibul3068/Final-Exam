@extends('website.master')

@section('title', 'About - Training Centre')

@section('body')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5 py-5 bg-white rounded-4 shadow-sm">
            <h1 class="display-4 fw-bold hero-title">About Our Training Centre</h1>
            <p class="lead text-muted mx-auto" style="max-width: 800px;">We are dedicated to providing high-quality, accessible education to help professionals advance in their careers and master new technologies.</p>
        </div>
    </div>

    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">
            <img src="https://img.freepik.com/free-photo/group-diverse-grads-throwing-caps-up-air_53876-56031.jpg" alt="Students" class="img-fluid rounded-4 shadow-lg">
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4">Our Mission</h2>
            <p class="text-muted">To empower individuals through knowledge and skills, bridging the gap between academic learning and industry requirements. We believe that everyone should have access to world-class training regardless of their background.</p>
            <div class="row g-4 mt-2">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        <span class="fw-bold">Practical Skills</span>
                    </div>
                    <p class="small text-muted">Hands-on projects and real-world scenarios.</p>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        <span class="fw-bold">Expert Led</span>
                    </div>
                    <p class="small text-muted">Learn from professionals active in the field.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row text-center mb-5 py-5 bg-light rounded-4">
        <div class="col-md-4">
            <h3 class="display-5 fw-bold text-primary mb-2">10k+</h3>
            <p class="text-muted fw-bold">Happy Students</p>
        </div>
        <div class="col-md-4">
            <h3 class="display-5 fw-bold text-primary mb-2">50+</h3>
            <p class="text-muted fw-bold">Expert Instructors</p>
        </div>
        <div class="col-md-4">
            <h3 class="display-5 fw-bold text-primary mb-2">100+</h3>
            <p class="text-muted fw-bold">Online Courses</p>
        </div>
    </div>
</div>
@endsection


