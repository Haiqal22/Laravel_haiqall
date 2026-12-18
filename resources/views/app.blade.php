<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #14532d;
            position: fixed;
            padding: 25px 15px;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .navbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h4 class="mb-4">📚 Perpustakaan</h4>

    <a href="/dashboard">Dashboard</a>
    <a href="/buku">Data Buku</a>
    <a href="/buku/create">Tambah Buku</a>

    <hr>

    <a href="/logout">Logout</a>

</div>

<div class="main-content">

    <div class="navbar shadow-sm mb-4">
        <strong>@yield('heading')</strong>
        <span>Admin Perpustakaan</span>
    </div>

    @yield('content')

</div>

</body>
</html>