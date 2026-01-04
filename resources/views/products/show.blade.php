@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6">
            <img src="{{ asset('assets/img/' . $product->p_img) }}"
                 class="img-fluid rounded shadow">
        </div>

        <div class="col-md-6">
            <h1 class="fw-bold">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->description }}</p>
            <h4 class="fw-bold text-primary">
                Rp{{ number_format($product->price) }}
            </h4>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1"
                       min="1" class="form-control w-25 mb-3">

                <button class="btn btn-primary">
                    Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
