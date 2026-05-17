<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY - Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary-yellow: #ffb43a; --dark-text: #2d2d5f; }
        body { 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1571091718767-18b5b1457add?q=80&w=2072');
            background-size: cover; background-position: center; height: 100vh;
            display: flex; align-items: center; font-family: 'Segoe UI', sans-serif;
        }
        .register-card { background: rgba(255, 255, 255, 0.95); border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .btn-register { background-color: var(--primary-yellow); color: white; font-weight: bold; }
        .btn-register:hover { background-color: #e09e2f; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card register-card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="color: var(--dark-text);"><i class="fas fa-hamburger text-warning"></i> BURGER SLAY</h2>
                    <p class="text-muted small">Buat akun barumu untuk mulai memesan</p>
                </div>

                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Masukkan nama kamu" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold small">Email Address</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="******" required>
                    </div>
                    <button type="submit" class="btn btn-register w-100 py-2 rounded-pill">Daftar Sekarang</button>
                </form>
                
                <div class="text-center mt-3">
                    <p class="small text-muted mb-0">Sudah punya akun? <a href="/login" class="text-warning fw-bold text-decoration-none">Sign In di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>