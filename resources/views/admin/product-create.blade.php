@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <h2>Add Product</h2>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @include('fixed.product-form')
        </form>
    </div>
@endsection
