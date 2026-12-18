@extends('layouts.app')

@section('title', 'Data Buku')
@section('heading', 'Data Buku')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <div>
        <h2>Data Buku</h2>
        <p class="text-muted">Kelola koleksi buku perpustakaan.</p>
    </div>

    <a href="/buku/create" class="btn btn-success h-25">
        + Tambah Buku
    </a>

</div>

<div class="card shadow-sm p-3">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Belajar Laravel</td>
                    <td>Budi Santoso</td>
                    <td>Informatika</td>
                    <td>2025</td>
                    <td>10</td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Belajar PHP</td>
                    <td>Andi</td>
                    <td>Erlangga</td>
                    <td>2024</td>
                    <td>15</td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection