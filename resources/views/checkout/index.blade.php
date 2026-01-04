@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Checkout</h1>

    <div class="row g-4">
        {{-- Ringkasan --}}
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                    @php $total = 0; @endphp

                    @foreach($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <strong>{{ $item['name'] }}</strong><br>
                                <small>x{{ $item['quantity'] }}</small>
                            </div>
                            <div>
                                Rp{{ number_format($subtotal) }}
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-3 fw-bold">
                        <span>Total</span>
                        <span>Rp{{ number_format($total) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data User --}}
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Data Pembeli</h5>

                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <input type="text"
                               class="form-control mb-3"
                               value="{{ auth()->user()->name }}"
                               readonly>

                        <input type="email"
                               class="form-control mb-3"
                               value="{{ auth()->user()->email }}"
                               readonly>

                        <button class="btn btn-success w-100">
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
