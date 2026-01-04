@extends('layouts.layout')

@section('content')

<div data-aos="fade-up" class="text-center py-5">
    <h1 class="fw-bold">Selamat datang di DharmaStoreV3 × AI</h1>
    <p class="lead text-muted">Perjalanan baru, level baru.</p>
</div>
<input data-aos="fade-up" type="varchar" placeholder="Cari produk, jasa, atau tanya AI..." class="form-control form-control-lg hover-shadow mb-4">
<section data-aos="fade-up" class="py-5 bg-light text-center shadow-lg rounded border border-black mb-4">
    <div class="container pb-4">
        <h1 class="display-4 fw-bold">DharmaStoreV3 × AI</h1>
        <p class="lead text-muted">
            Platform kreatif yang menyediakan produk digital, jasa teknologi, dan solusi berbasis AI.
            <br>
            Jelajahi berbagai layanan kami yang dirancang untuk memenuhi kebutuhan Anda.
        </p>
    </div>
</section>
<div class="container d-flex gap-3 overflow-x-scroll overflow-hidden pb-3 mb-4"
     style="scroll-snap-type: x mandatory;">
    
    <a href="/products" class="text-decoration-none text-dark">
        <div class="card home-card rounded" data-aos="fade-up">

            <img src="{{ asset('assets/img/products.jpg') }}" 
                 alt="Illustration" 
                 class="card-img-top img-fluid rounded-3">

            <div class="card-body">
                <p class="card-text text-wrap fw-bold m-0">
                    Halaman Produk & Jasa
                </p>
            </div>
        </div>
    </a>

    <a href="/services" class="text-decoration-none text-dark">
        <div class="card home-card rounded" data-aos="fade-up">

            <img src="{{ asset('assets/img/services.jpg') }}" 
                 alt="Illustration" 
                 class="card-img-top img-fluid rounded-3">

            <div class="card-body">
                <p class="card-text text-wrap fw-bold m-0">
                    Halaman Layanan AI & Teknologi
                </p>
            </div>
        </div>
    </a>
</div>
<div class="py-5 px-5 bg-light text-left shadow-lg rounded border border-black" data-aos="fade-up">
    <h2 class="fw-bold">Kenapa memilih DharmaStoreV3 × AI?</h2>
    <ul>
        <li><p class="fw-bold">Harga bersahabat</p></li>
        <li><p class="fw-bold">Kualitas bermutu</p></li>
        <li><p class="fw-bold">Jasa semi-premium dengan harga terjangkau</p></li>
        <li><p class="fw-bold">Jasa dapat diandalkan, benefit besar</p></li>
    </ul>
</div>

@endsection
