<div id="sidebar" class="sidebar bg-dark text-white p-3">
    <h4 class="fw-bold mb-4">Admin Panel</h4>

    <ul class="nav flex-column gap-2">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">📊 Dashboard</a>
        </li>
        <li>
            <a href="{{ route('admin.products.index') }}" class="nav-link text-white">📦 Produk</a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}" class="nav-link text-white">👤 User</a>
        </li>
        <li>
            <a href="{{ route('admin.orders.index') }}" class="nav-link text-white">🛒 Pesanan</a>
        </li>
        <li class="mt-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf  
                <button class="btn btn-sm btn-danger w-100">Logout</button>
            </form>
        </li>
    </ul>
</div>
