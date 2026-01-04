@extends('layouts.admin')

@section('content')
<!--div class="container">
    <h1>Orders</h1>
    <table class="table table-hover shadow-sm">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Total Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
            <tr data-bs-toggle="collapse" data-bs-target="#details-{{ $order->id }}" style="cursor: pointer;">
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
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
            </tr>

            <tr class="collapse" id="details-{{ $order->id }}">
                <td colspan="5" class="bg-light">
                    <div class="p-3">
                        <h6><strong>Detail Produk:</strong></h6>
                        <table class="table table-sm table-bordered bg-white">
                            <thead class="table-dark">
                                <tr>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price) }}</td>
                                    <td>Rp {{ number_format($item->quantity * $item->price) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div-->

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Total</th>
      <th>Status</th>
    </tr>
  </thead>

  <tbody>
    @foreach ($orders as $order)

    <!-- ROW UTAMA -->
    <tr class="order-row"
        data-target="detail-{{ $order->id }}">
      <td>#{{ $order->id }}</td>
      <td>{{ $order->name }}</td>
      <td>Rp {{ number_format($order->total) }}</td>
      <td>
        <span class="badge bg-{{ 
            $order->status === 'paid' ? 'success' :
            ($order->status === 'pending' ? 'warning' : 'danger')
        }}">
          {{ strtoupper($order->status) }}
        </span>
      </td>
    </tr>

    <!-- DETAIL ROW -->
    <tr id="detail-{{ $order->id }}" class="order-detail d-none bg-light">
      <td colspan="4">
        <table class="table table-sm mb-0">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Qty</th>
              <th>Harga</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
            <tr>
              <td>{{ $item->name }}</td>
              <td>{{ $item->quantity }}</td>
              <td>Rp {{ number_format($item->price) }}</td>
              <td>Rp {{ number_format($item->quantity * $item->price) }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </td>
    </tr>

    @endforeach
  </tbody>
</table>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.order-row').forEach(row => {
    row.addEventListener('click', (e) => {

      // proteksi kalau nanti ada link / button di dalam row
      if (e.target.closest('a, button, input')) return;

      const detailId = row.dataset.target;
      const detailRow = document.getElementById(detailId);

      if (!detailRow) return;

      detailRow.classList.toggle('d-none');
    });
  });
});
</script>


@endsection