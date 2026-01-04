@extends('layouts.layout')

@section('content')
<div class="py-4" data-aos="fade-up">
    <h2 class="fw-bold">Contact</h2>
    <p class="text-muted">Hubungi Dharma di halaman ini.</p>
</div>
<div class="py-5 px-5 bg-light text-left shadow-lg rounded border border-black" data-aos="fade-up">
    <a href="https://wa.me/+6285167202013" class="d-flex gap-2" style="text-decoration: none; color: black;">
        <img src="{{ asset('assets/img/WA.png') }}" alt="WA Icon" width="50" height="50">
        <h2 class="fw-bold">Whatsapp</h2>
    </a>
</div>
@endsection
