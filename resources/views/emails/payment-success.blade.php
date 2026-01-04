<h2>Pembayaran Berhasil 🎉</h2>

<p>Halo {{ $order->user->name }},</p>

<p>Pesanan <strong>#{{ $order->id }}</strong> telah berhasil dibayar.</p>

<p>Total: <strong>Rp {{ number_format($order->total) }}</strong></p>

<p>Terima kasih telah berbelanja 🙏</p>
