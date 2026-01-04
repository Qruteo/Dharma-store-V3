@extends('layouts.layout')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white shadow-md rounded-lg p-6 text-center">
            <h1 class="fw-bold font-bold mb-4 text-green-600">Pembayaran Berhasil!</h1>
            <p class="mb-6">Terima kasih atas pembelian Anda. Pembayaran Anda telah diproses dengan sukses.</p>
            <a href="{{ route('orders.index') }}" class="btn btn-success btn-lg">
                Lihat Pesanan Anda
            </a>
        </div>
    </div>
@endsection