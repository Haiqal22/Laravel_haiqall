@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('heading', 'Tambah Buku')

@section('content')

<div class="card shadow-sm p-4">

    <h3>Tambah Data Buku</h3>

    <form>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" class="form-control"
                   placeholder="Masukkan judul buku">
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" class="form-control"
                   placeholder="Masukkan nama penulis">
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" class="form-control"
                   placeholder="Masukkan penerbit">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" class="form-control"
                   placeholder="2025">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select">
                <option>Pilih Kategori</option>
                <option>Pemrograman</option>
                <option>Novel</option>
                <option>Sejarah</option>
                <option>Agama</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" class="form-control"
                   placeholder="Jumlah stok">
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Buku
        </button>

        <a href="/buku" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection