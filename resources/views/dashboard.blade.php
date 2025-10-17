<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .dashboard-welcome { background: #e6ffed; border: 1px solid #b2d8b5; padding: 20px; border-radius: 8px; }
        .dashboard-welcome h1 { margin-top: 0; }
    </style>
</head>
<body>

    <div class="dashboard-welcome">
        <h1>Selamat Datang, {{ session('username') }}!</h1>
        <p>Anda telah berhasil login ke halaman dashboard.</p>
        <br>
        <a href="{{ route('login') }}">Logout (Kembali ke Login)</a>
    </div>

</body>
</html>