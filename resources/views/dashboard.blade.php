@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<h2>Selamat Datang!</h2>

<p class="text-muted">
    Sistem Informasi Manajemen Perpustakaan
</p>

<div class="row mt-4">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
            <h6>Total Buku</h6>
            <h2>120</h2>
            <p class="text-success">Koleksi perpustakaan</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
            <h6>Total Kategori</h6>
            <h2>8</h2>
            <p class="text-success">Kategori buku</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4">
            <h6>Total Pengguna</h6>
            <h2>25</h2>
            <p class="text-success">Pengguna terdaftar</p>
        </div>
    </div>

</div>

<div class="card shadow-sm p-4 mt-3">

    <h4>Informasi Perpustakaan</h4>

    <p>
        Aplikasi ini dibuat untuk memudahkan pengelolaan
        data buku perpustakaan secara digital.
    </p>

</div>

@endsection