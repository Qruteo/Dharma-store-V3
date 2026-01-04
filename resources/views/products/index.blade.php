@extends('layouts.layout')

@section('content')

<div data-aos="fade-up" class="text-center py-5">
    <h1 class="fw-bold">Produk & Jasa</h1>
    <p class="lead text-muted">tersedia kebutuhan makanan dan layanan dalam bidang edukasi atau IT</p>
</div>

<div class="container d-flex gap-3 overflow-x-auto pb-3"
     style="scroll-snap-type: x mandatory;"
     id="product-list">

@foreach ($products as $product)
    <div class="card home-card rounded-3 flex-shrink-0" 
         style="scroll-snap-align: start;"
         data-aos="fade-up">

        {{-- Klik ke detail --}}
        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
            <img src="{{ asset('assets/img/' . $product->p_img) }}"
                 class="card-img-top rounded-3"
                 alt="{{ $product->name }}">
        </a>

        <div class="card-body">
            <a href="{{ route('products.show', $product->id) }}"
               class="text-decoration-none text-dark">
                <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
            </a>

            <p class="mb-2 text-muted">
                Rp{{ number_format($product->price) }}
            </p>

            {{-- Add to cart cepat (qty = 1) --}}
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">

                <button class="btn btn-primary btn-sm w-100">
                    + Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
@endforeach

</div>

@endsection