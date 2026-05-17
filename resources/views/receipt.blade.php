<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY - Official Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #f1f3f5; 
            font-family: 'Courier New', Courier, monospace; /* Gaya font mesin kasir klasik tapi clean */
            color: #333;
        }
        .receipt-container {
            max-width: 450px;
            margin: 50px auto;
            padding: 10px;
        }
        .receipt-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            padding: 30px;
            position: relative;
            border: 1px solid #eaeaea;
        }
        /* Efek potongan kertas bergelombang di bagian atas & bawah struk estetik */
        .receipt-card::before, .receipt-card::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            height: 10px;
            background-size: 16px 10px;
        }
        .receipt-card::before {
            top: -10px;
            background-image: radial-gradient(circle at 8px -4px, transparent 8px, #ffffff 8px);
        }
        .receipt-card::after {
            bottom: -10px;
            background-image: radial-gradient(circle at 8px 14px, transparent 8px, #ffffff 8px);
        }
        .brand-title {
            font-family: 'Segoe UI', sans-serif;
            font-weight: 800;
            letter-spacing: 2px;
            color: #212529;
        }
        .dashed-line {
            border-top: 2px dashed #bbb;
            margin: 15px 0;
        }
        .meta-text {
            font-size: 0.85rem;
            color: #666;
        }
        .item-name {
            font-weight: bold;
            font-size: 1.05rem;
        }
        .topping-list {
            font-size: 0.9rem;
            color: #555;
            padding-left: 15px;
        }
        .total-section {
            font-size: 1.2rem;
            font-weight: bold;
            color: #d9534f;
        }
        .badge-status {
            background-color: #28a745;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 50px;
            text-transform: uppercase;
        }
        .note-box {
            background-color: #f8f9fa;
            border-left: 3px solid #ffb43a;
            padding: 10px;
            font-size: 0.85rem;
            color: #555;
            font-style: italic;
        }
        .btn-back {
            background-color: #ffb43a;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            transition: all 0.2s;
        }
        .btn-back:hover {
            background-color: #e09e2f;
            color: white;
        }
        /* Efek Print langsung */
        @media print {
            body { background: white; }
            .receipt-container { margin: 0; max-width: 100%; }
            .receipt-card { box-shadow: none; border: none; }
            .btn-back { display: none; }
        }
    </style>
</head>
<body>

<div class="container receipt-container">
    <div class="receipt-card">
        
        <div class="text-center mb-4">
            <h3 class="brand-title m-0"><i class="fas fa-hamburger text-warning"></i> BURGER SLAY</h3>
            <div class="meta-text mt-1">Lhokseumawe, Aceh</div>
            <div class="meta-text">Telp: 0823-1771-8651</div>
        </div>

        <div class="dashed-line"></div>

        <div class="row meta-text g-2">
            <div class="col-6 text-start">STATUS: <span class="badge-status">PAID</span></div>
            <div class="col-6 text-end">ORDER #{{ rand(1000, 9999) }}</div>
            <div class="col-12 text-start">TANGGAL: {{ date('d-m-Y H:i') }} WIB</div>
        </div>

        <div class="dashed-line"></div>

        <div class="d-flex justify-content-between align-items-center my-2">
            <span class="item-name">{{ $nama_menu }}</span>
            <span class="fw-bold">x{{ $quantity ?? 1}}</span>
        </div>

        <div class="mb-3">
            <div class="meta-text text-uppercase fw-bold text-muted" style="font-size: 0.75rem;">Extra Toppings:</div>
            @if(!empty($toppings))
                <ul class="list-unstyled topping-list m-0 mt-1">
                    @foreach($toppings as $topping)
                        <li><i class="fas fa-check text-success me-1" style="font-size: 0.75rem;"></i> + {{ $topping }}</li>
                    @endforeach
                </ul>
            @else
                <span class="text-muted small italic ps-2">- No Extra Topping</span>
            @endif
        </div>

        @if(!empty($catatan))
        <div class="mb-3">
            <div class="meta-text text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem;">Notes:</div>
            <div class="note-box rounded shadow-sm">
                "{{ $catatan }}"
            </div>
        </div>
        @endif

        <div class="dashed-line"></div>

        <div class="d-flex justify-content-between align-items-center total-section my-3">
            <span>TOTAL BAYAR:</span>
            <span>Rp {{ number_format($total_pembayaran, 0, ',', '.') }}</span>
        </div>

        <div class="dashed-line"></div>

        <div class="text-center my-4 meta-text">
            <div class="fw-bold">Terima kasih telah memesan di Burger Slay!</div>
            <div class="text-muted mt-1 small">Pesananmu sedang diracik dengan penuh rasa sayang di dapur. Slay terus harimu! ✨</div>
        </div>
        
        <div class="mt-4 text-center">
            <a href="/menu" class="btn btn-back w-100 py-3 rounded-3 shadow-sm fw-bold text-uppercase" style="font-family: 'Segoe UI', sans-serif; letter-spacing: 0.5px;">
                Selesai & Kembali ke Menu
            </a>
        </div>
    </div>
</div>

</body>
</html>