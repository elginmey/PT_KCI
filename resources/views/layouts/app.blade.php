<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kota Cerdas Indonesia</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f5f7fa;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            padding: 15px 50px;
            background: white;
        }

        .navbar ul {
            display: flex;
            list-style: none;
        }

        .navbar ul li {
            margin: 0 15px;
        }

        .navbar a {
            text-decoration: none;
            color: black;
        }

        .hero {
            display: flex;
            padding: 50px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        .primary {
            background: #2bb3a3;
            color: white;
        }

        .secondary {
            background: #ddd;
        }

        .card {
            cursor: pointer;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div><b>Kota Cerdas</b> Indonesia</div>

    <ul>
        <li><a href="{{ route('proses') }}">Home</a></li>
        <li><a href="{{ route('proses') }}">Kategori Produk</a></li>
        <li><a href="{{ route('proses') }}">Promo</a></li>
        <li><a href="{{ route('proses') }}">Berita Teknologi</a></li>
        <li><a href="{{ route('proses') }}">Tentang Kami</a></li>
    </ul>

    <input type="text" placeholder="Cari...">
</header>

@yield('content')

</body>
</html>
