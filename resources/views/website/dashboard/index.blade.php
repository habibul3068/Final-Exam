@extends('admin.master')

@section('title', 'Dashboard')

@section('admin-body')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="welcome-card text-center">
    <h1 class="display-4">Welcome Back, {{ Auth::user()->name }}!</h1>
    <p class="lead">We're glad to see you again. Manage your training centre efficiently from here.</p>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 border-start border-primary border-5">
            <div class="card-body">
                <h5 class="card-title d-flex justify-content-between align-items-center">
                    Services
                    <i class="bi bi-briefcase text-primary fs-3"></i>
                </h5>
                <p class="card-text text-muted">Manage your training centre's services.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('service.index') }}" class="btn btn-primary">Manage Services</a>
                    <a href="{{ route('service.add') }}" class="btn btn-outline-primary">Add New Service</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 border-start border-success border-5">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="card-title">Live Website</h5>
                <i class="bi bi-globe text-success fs-1 mb-3"></i>
                <div class="d-grid">
                    <a href="{{ route('website.home') }}" class="btn btn-success">View Landing Page</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
