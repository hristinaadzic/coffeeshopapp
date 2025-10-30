@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">All Products</h2>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Add New Product</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Image</th>
                <th>Price / Sizes</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $index => $product)
                <tr>
                    <td>{{ $products->firstItem() + $index }}</td>
                    <td class="fw-bold">{{ $product->name }}</td>
                    <td>{{ $product->category?->name ?? '-' }}</td>
                    <td style="max-width: 200px;">{{ Str::limit($product->description, 50) }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('assets/img/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="img-thumbnail" style="width: 80px; height: auto;">
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </td>
                    <td>
                        @if($product->sizes->count())
                            <ul class="mb-0">
                                @foreach($product->sizes as $size)
                                    <li>{{ $size->name }}:
                                        <span class="fw-bold">{{ number_format($size->pivot->price, 2) }} €</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="fw-bold">{{ number_format($product->price ?? 0, 2) }} €</span>
                        @endif
                    </td>
                    <td>
                        @if($product->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $product->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary mr-3">
                                Edit
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No products found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
