<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background-color: #ffb43a !important; }
        .food-card { border: none; border-radius: 15px; transition: 0.3s; background: white; }
        .food-card:hover { transform: scale(1.03); }
        .burger-img { height: 100px; object-fit: contain; padding: 15px; }
        .btn-order { background-color: #ffb43a; color: white; font-weight: bold; border-radius: 8px; text-decoration: none; display: inline-block; text-align: center; }
        .btn-order:hover { background-color: #e09e2f; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-hamburger"></i> BURGER SLAY</a>
            <div class="d-flex align-items-center gap-3">
                <a href="/pesanan-saya" class="btn btn-dark btn-sm fw-bold px-3 shadow-sm"><i class="fas fa-list me-1"></i> Pesanan Saya</a>
                <span class="navbar-text text-white fw-bold d-none d-md-inline">Halo, {{ Auth::user()->name }}!</span>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="text-center mb-5 fw-bold" style="color: #2d2d5f;">Pilih Menu Burger Favoritmu</h2>
        <div class="row g-4">
            @foreach($menus as $menu)
            <div class="col-6 col-md-2">
                <div class="card food-card shadow-sm h-100 d-flex flex-column justify-content-between">
                    
                    <div class="text-center bg-white rounded-top">
                        <img src="{{ asset('image/' . $menu->gambar_menu) }}" class="card-img-top burger-img" alt="{{ $menu->nama_menu }}">
                    </div>

                    <div class="card-body p-2 text-center d-flex flex-column justify-content-between flex-grow-1">
                        
                        <div class="d-flex align-items-center justify-content-center" style="min-height: 45px; margin-bottom: 5px;">
                            <h6 class="menu-title m-0">{{ $menu->nama_menu }}</h6>
                        </div>

                        <div class="mt-auto">
                            <div class="menu-price">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</div>
                            <a href="/order/{{ $menu->id }}" class="btn btn-order w-80 py-2">Order Now</a>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>