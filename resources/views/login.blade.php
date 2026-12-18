<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #14532d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: white;
            width: 400px;
            max-width: 90%;
            padding: 35px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="login-box shadow">

    <h3 class="text-center">📚 Perpustakaan</h3>
    <p class="text-center text-muted">Silakan login ke akun Anda</p>

    <form>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control"
                   placeholder="Masukkan email">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control"
                   placeholder="Masukkan password">
        </div>

        <button type="submit" class="btn btn-success w-100">
            Login
        </button>
    </form>

    <p class="text-center mt-3">
        Belum punya akun?
        <a href="/register">Daftar</a>
    </p>

</div>

</body>
</html>
