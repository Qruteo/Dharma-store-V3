@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Keranjang Belanja</h1>

    @if(count($cart) === 0)
        <div class="alert alert-info text-center">
            Keranjang masih kosong
        </div>
    @else
    <div id="cart-wrapper"
     data-update-url="{{ route('cart.updateQty') }}">
        <div class="table-responsive overflow-auto">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <tr>
                            <td class="d-flex align-items-center gap-3">
                                <img src="{{ asset('assets/img/' . $item['p_img']) }}"
                                     width="60"
                                     class="rounded">
                                <strong>{{ $item['name'] }}</strong>
                            </td>
                            <td>Rp{{ number_format($item['price']) }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            onclick="changeQty({{ $id }}, -1)">
                                        −
                                    </button>

                                    <input type="number"
                                           class="form-control form-control-sm qty-input"
                                           style="width: 50px"
                                           min="1"
                                           value="{{ $item['quantity'] }}"
                                           data-id="{{ $id }}"
                                           oninput="updateQtyDebounced({{ $id }}, this.value)">

                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            onclick="changeQty({{ $id }}, 1)">
                                        +
                                    </button>
                                </div>
                            </td>

                            <td id="subtotal-{{ $id }}">
                                Rp{{ number_format($subtotal) }}
                            </td>

                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        ✕
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th id="cart-total">
                            Rp{{ number_format($total) }}
                        </th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="text-end mt-4">
            <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg">
                Checkout
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
