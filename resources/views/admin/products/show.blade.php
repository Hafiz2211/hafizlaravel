@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Product Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" 
                    onclick="return confirm('Are you sure you want to delete this product?')">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <!-- ADD IMAGE DISPLAY -->
                @if($product->image)
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 300px;">
                    </div>
                @endif
                
                <h5 class="card-title">{{ $product->name }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">${{ number_format($product->price, 2) }}</h6>
                <p class="card-text">{{ $product->description }}</p>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Quantity:</strong> {{ $product->quantity }}
                    </li>
                    <li class="list-group-item">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </li>
                    <li class="list-group-item">
                        <strong>Created:</strong> {{ $product->created_at->format('M d, Y H:i') }}
                    </li>
                    <li class="list-group-item">
                        <strong>Last Updated:</strong> {{ $product->updated_at->format('M d, Y H:i') }}
                    </li>
                </ul>
                
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
            </div>
        </div>
    </div>
</div>
@endsection