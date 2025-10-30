@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <h2>Edit Product</h2>
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('fixed.product-form')
        </form>
    </div>
@endsection
