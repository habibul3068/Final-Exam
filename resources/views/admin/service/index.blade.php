@extends('admin.master')

@section('title', 'Manage Services')

@section('admin-body')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">All Services</h4>
        <a href="{{ route('service.add') }}" class="btn btn-primary btn-sm">Add New Service</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" width="70" class="img-thumbnail">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $service->title }}</td>
                        <td>${{ number_format($service->price, 2) }}</td>
                        <td>
                            @if($service->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('service.edit', $service->id) }}" class="btn btn-info text-white" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="{{ route('service.delete', $service->id) }}" class="btn btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this service?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No services found. <a href="{{ route('service.add') }}">Create one now</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
