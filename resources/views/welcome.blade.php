<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary-yellow: #ffb43a; --dark-text: #2d2d5f; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: var(--dark-text); background-color: #f8f9fa; }
        
        /* Navbar */
        .navbar { background: white !important; padding: 15px 0; }
        .navbar-brand { font-weight: bold; color: var(--dark-text) !important; font-size: 24px; }
        .nav-link { color: var(--dark-text) !important; font-weight: 500; margin-left: 20px; }

        /* Hero Section (Sesuai Gambar Referensi yang Gelap Mewah) */
        .hero { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1571091718767-18b5b1457add?q=80&w=2072');
            background-size: cover; background-position: center; height: 80vh;
            display: flex; align-items: center; color: white;
        }
        .hero h1 { font-size: 4rem; font-weight: bold; margin-bottom: 20px; }
        .hero h1 span { color: transparent; -webkit-text-stroke: 1px white; }
        .btn-menu { background: var(--primary-yellow); color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-menu:hover { background-color: #e09e2f; color: white; }

        /* About / Our Story Section (Tanda Play Video SUDAH DIHAPUS) */
        .about-section { padding: 80px 0; background: white; }
        .about-img { border-radius: 20px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .tagline { color: #888; font-size: 14px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; }
        .about-title { font-size: 32px; font-weight: bold; margin: 15px 0; }
        .about-title span { color: var(--primary-yellow); }

        /* Product Showcase Section */
        .product-section { padding: 80px 0; }
        .burger-preview-card { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; background: white; }
        .burger-preview-card:hover { transform: translateY(-10px); }
        .burger-img { height: 220px; object-fit: contain; padding: 20px; }
        .btn-login-order { background-color: transparent; border: 2px solid var(--primary-yellow); color: var(--primary-yellow); font-weight: bold; width: 100%; padding: 10px; border-radius: 8px; text-decoration: none; display: inline-block; text-align: center; }
        .btn-login-order:hover { background-color: var(--primary-yellow); color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-hamburger text-warning"></i> BURGER SLAY</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item ms-3">
                        <a href="/login" class="btn btn-warning fw-bold text-white px-4"><i class="fas fa-user me-2"></i>Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container text-start">
            <p class="lead mb-0" style="color: var(--primary-yellow); font-weight: 600;">The Best Burger in Lhokseumawe</p>
            <h1>Steak <span>Burger</span></h1>
            <p class="w-50 mb-4 text-light opacity-75">Lhokseumawe's finest burger experience. Combining high-quality ingredients with bold flavors to elevate your dining satisfaction.</p>
            <div class="d-flex">
                <a href="/login" class="btn-menu">Order Now 🍔</a>
            </div>
        </div>
    </section>

    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=600" class="about-img" alt="Burger Premium">
                </div>
                <div class="col-md-6 ps-md-5">
                    <p class="tagline">Our story</p>
                    <h2 class="about-title">Burgers! You won't Find Anywhere Else with Best Quality <span>Ingredients</span></h2>
                    <p class="text-muted">We believe a great burger is more than just food—it’s an art. From our soft, toasted buns to our signature sauces, we perfect every layer to elevate your everyday comfort food into something extraordinary.</p>
                </div>
            </div>
        </div>
    </section>
    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">&copy; 2026 BURGER SLAY - CEO Hurul Aini</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>