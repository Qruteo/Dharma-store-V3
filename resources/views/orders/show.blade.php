@extends('layouts.layout')

@section('content')
<div class="container py-5">

    <h1 class="fw-bold mb-4">Detail Order</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ 
                    $order->status === 'paid' ? 'success' :
                    ($order->status === 'pending' ? 'warning' :
                    'danger')
                }}">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
            <p><strong>Total:</strong> Rp{{ number_format($order->total) }}</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Item Pesanan</h5>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>Rp{{ number_format($item->price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    Rp{{ number_format($item->price * $item->quantity) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <h5>Total: <strong>Rp{{ number_format($order->total) }}</strong></h5>
            </div>

            {{-- nanti tombol payment di sini --}}
            @if ($order->status === 'pending')
            <div class="text-end mt-4">
                <button type="button" id="pay-button" class="btn btn-success btn-lg" data-token="{{ route('payment.token', $order->id) }}">
                    Bayar Sekarang
                </button>
            </div>
            @endif  
        </div>
    </div>
</div>
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('pay-button');
    if (!payBtn) return;

    document.getElementById('pay-button').addEventListener('click', function () {
        fetch(this.dataset.token)
            .then(res => res.json())
            .then(data => {
                if (!data.snap_token) {
                    alert('Token pembayaran tidak ditemukan');
                    return;
                }

                if (!window.snap) {
                    alert('Payment service blocked by browser');
                    return;
                }
                
                window.snap.pay(data.snap_token, {
                    onSuccess: function(){
                        window.location.href = "{{ route('payment.finish') }}";
                    },
                    onPending: function(){
                        console.log('pending');
                    },
                    onError: function(){
                        alert('Pembayaran gagal');
                    },
                    onClose: function(){
                        alert('Anda menutup popup pembayaran tanpa menyelesaikan pembayaran');
                    }
                });
            });
    });
});
</script>
@endsection