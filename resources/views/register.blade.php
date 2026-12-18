<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #14532d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            background: white;
            width: 420px;
            max-width: 90%;
            padding: 35px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="register-box shadow">

    <h3 class="text-center">Buat Akun</h3>
    <p class="text-center text-muted">
        Daftar akun perpustakaan
    </p>

    <form>

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" class="form-control"
                   placeholder="Nama lengkap">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control"
                   placeholder="Email">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control"
                   placeholder="Password">
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" class="form-control"
                   placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn btn-success w-100">
            Register
        </button>

    </form>

    <p class="text-center mt-3">
        Sudah punya akun?
        <a href="/login">Login</a>
    </p>

</div>

</body>
</html>