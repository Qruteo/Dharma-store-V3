@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2 class="fw-bold mb-4">Admin Dashboard</h2>

    {{-- Statistik Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Produk</h6>
                    <h3 class="fw-bold">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Nilai Produk</h6>
                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalValue) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Produk Terbaru</h6>
                    <h3 class="fw-bold">{{ $latestProducts->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- List Produk Terbaru --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            Produk Terbaru
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price) }}</td>
                            <td>{{ $product->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
