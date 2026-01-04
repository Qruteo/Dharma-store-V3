@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Riwayat Pembayaran</h2>

    @if ($orders->isEmpty())
        <div class="alert alert-info">
            Belum ada transaksi.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>Rp {{ number_format($order->total) }}</td>
                        <td>
                            <span class="badge bg-{{ 
                                $order->status === 'paid' ? 'success' :
                                ($order->status === 'pending' ? 'warning' :
                                'danger')
                            }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
