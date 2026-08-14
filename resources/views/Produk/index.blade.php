<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(180deg, #87CEEB 0%, #5EC8E8 35%, #2E9CCA 60%, #1E7BA8 100%);
        }
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 40px; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
        }
        .navbar .logo { color: #fff; font-size: 20px; font-weight: 700; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; margin-left: 20px; }
        .container { max-width: 1000px; margin: 0 auto; padding: 40px 20px 100px; }
        h1 { color: #fff; text-align: center; margin-bottom: 20px; }
        .search-box {
            display: flex; justify-content: center; margin-bottom: 30px;
        }
        .search-box input {
            width: 320px; padding: 10px 14px; border-radius: 10px; border: none; font-size: 14px;
        }
        .search-box button {
            padding: 10px 18px; margin-left: 8px; border: none; border-radius: 10px;
            background: #1E7BA8; color: #fff; font-weight: 600; cursor: pointer;
        }
        .grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px;
        }
        .card {
            background: rgba(255,255,255,0.9); border-radius: 14px; padding: 16px;
            border: 2px solid rgba(255,255,255,0.5); text-align: center;
        }
        .card .img-placeholder {
            width: 100%; height: 140px; background: #EAF6FB; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 40px; margin-bottom: 10px;
        }
        .card h3 { color: #1E7BA8; font-size: 15px; margin-bottom: 4px; }
        .card .price { color: #2E9CCA; font-weight: 700; margin-bottom: 4px; }
        .card .stock { color: #5EC8E8; font-size: 12px; }
        .empty { color: #fff; text-align: center; margin-top: 40px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🏖️ PKL Login App</div>
        <div>
            <a href="/dashboard">Beranda</a>
            <a href="/produk">Katalog</a>
        </div>
    </nav>

    <div class="container">
        <h1>👕 Katalog Baju</h1>

        <form method="GET" action="/produk" class="search-box">
            <input type="text" name="search" placeholder="Cari nama baju..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </form>

        @if ($products->isEmpty())
            <p class="empty">Belum ada produk.</p>
        @else
            <div class="grid">
                @foreach ($products as $product)
                    <div class="card">
                        <div class="img-placeholder">👕</div>
                        <h3>{{ $product->name }}</h3>
                        <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="stock">Stok: {{ $product->stock }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>