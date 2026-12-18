@extends('layouts.app')

@section('title', 'Edit Buku')
@section('heading', 'Edit Buku')

@section('content')

<div class="card shadow-sm p-4">

    <h3>Edit Data Buku</h3>

    <form>

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" class="form-control"
                   value="Belajar Laravel">
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" class="form-control"
                   value="Budi Santoso">
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" class="form-control"
                   value="Informatika">
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" class="form-control"
                   value="2025">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" class="form-control"
                   value="10">
        </div>

        <button type="submit" class="btn btn-success">
            Update Buku
        </button>

        <a href="/buku" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection