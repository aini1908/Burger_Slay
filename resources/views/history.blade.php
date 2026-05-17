<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY - My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background-color: #ffb43a !important; }
        .history-card { border: none; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.04); background: white; }
        .table th { background-color: #2d2d5f; color: white; border: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/menu"><i class="fas fa-hamburger"></i> BURGER SLAY</a>
            <div class="d-flex gap-3">
                <a href="/menu" class="btn btn-light btn-sm fw-bold px-3">Back to Menu</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0" style="color: #2d2d5f;"><i class="fas fa-history text-warning me-2"></i> Riwayat Pesanan Saya</h2>
            <span class="badge bg-dark px-3 py-2 rounded-pill">User: {{ Auth::user()->name }}</span>
        </div>

        <div class="card history-card p-4">
            @if($orders->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-folder-open text-muted fa-3x mb-3"></i>
                    <p class="text-muted h5">Kamu belum pernah memesan burger apa pun.</p>
                    <a href="/menu" class="btn btn-warning text-white fw-bold mt-2">Pesan Sekarang</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th class="text-start">Menu Burger</th>
                                <th class="text-start">Extra Toppings</th>
                                <th class="text-start">Notes</th>
                                <th>Qty</th>
                                <th>Total Bayar</th>
                                <th>Tanggal Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $index => $order)
                            <tr class="text-center">
                                <td class="fw-bold text-muted">{{ $index + 1 }}</td>
                                <td class="text-start fw-bold text-dark">{{ $order->nama_menu }}</td>
                                <td class="text-start"><span class="badge bg-light text-dark border">{{ $order->toppings }}</span></td>
                                <td class="text-start text-muted small"><em>"{{ $order->catatan }}"</em></td>
                                <td class="fw-bold">{{ $order->quantity }}</td>
                                <td class="text-danger fw-bold">Rp {{ number_format($order->total_pembayaran, 0, ',', '.') }}</td>
                                <td class="text-muted small">{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</body>
</html>