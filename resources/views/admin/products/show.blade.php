@extends('layouts.admin')
@section('content')
<div class="container d-flex flex-column">
    <h1>Product Details</h1>
    <div class="card home-card rounded-3">
        <div class="card-body">
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text">{{ $product->description }}</p>
            <p class="card-text"><strong>Price:</strong> Rp {{ number_format($product->price) }}</p>
            @if($product->p_img)
                <img src="{{ asset('assets/img/' . $product->p_img) }}" alt="Product Image" class="img-fluid">
            @endif
        </div>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-3 align-self-start px-4">Back to List</a>
</div>
@endsection