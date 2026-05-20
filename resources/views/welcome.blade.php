<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Kuis Web</title>
    <style>
        /* CSS simpel untuk membuat tampilan navbar */
        body {
            margin: 0;
            font-family: sans-serif;
        }
        .navbar {
            background-color: #333;
            overflow: hidden;
        }
        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }
        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('fakultas.index') }}">Data Fakultas</a>
        <a href="{{ route('prodi.index') }}">Data Prodi</a>
    </div>

    <div class="content">
        <h2>Selamat Datang di Aplikasi Akademik!</h2>
        <p>Silakan klik menu di atas untuk mengelola data Fakultas dan Program Studi.</p>
    </div>

</body>
</html>