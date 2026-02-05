@extends('website.master')

@section('title', 'Contact - Training Centre')

@section('body')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5 py-5 bg-white rounded-4 shadow-sm">
            <h1 class="display-4 fw-bold hero-title">Get In Touch</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Have questions about our courses or need help choosing the right path? Our team is here to help you.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-4">Contact Information</h4>
                <div class="d-flex mb-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Our Location</h6>
                        <p class="text-muted mb-0 small">Dhaka, Bangladesh</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-telephone-fill text-success"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone Number</h6>
                        <p class="text-muted mb-0 small">+880 123 456 789</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-envelope-fill text-info"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email Address</h6>
                        <p class="text-muted mb-0 small">info@trainingcentre.com</p>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="fw-bold mb-3">Follow Us</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-4">Send us a Message</h4>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Full Name</label>
                            <input type="text" class="form-control bg-light border-0 py-2" placeholder="Your name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Email Address</label>
                            <input type="email" class="form-control bg-light border-0 py-2" placeholder="Your email">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Subject</label>
                            <input type="text" class="form-control bg-light border-0 py-2" placeholder="How can we help?">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Message</label>
                            <textarea class="form-control bg-light border-0 py-2" rows="4" placeholder="Your message here..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-5 py-2 mt-2">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


