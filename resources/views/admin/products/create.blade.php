@extends('layouts.admin')

@section('content')
    <form action="{{ route('admin.products.store') }}" method="POST" class="form-group p-4 gap-3 d-flex flex-column shadow-lg rounded bg-light" data-aos="fade-up">
    @csrf

    <h2 class="text-center fw-bold">Tambah Produk Baru</h2>

    <div class="form-group gap-3 d-flex flex-column px-4">    
        <input type="text" name="name" class="form-control form-control-md" placeholder="Nama Produk" required>
        <textarea name="description" class="form-control form-control-md" placeholder="Deskripsi"></textarea>
        <input type="text" name="p_img" class="form-control form-control-md" placeholder="Foto Produk" required>
        <input type="number" name="price" class="form-control form-control-md " placeholder="Harga">
        <button type="submit" class="btn btn-primary px-4 align-self-center">
            Simpan
        </button>
    </div>
</form>
@endsection
