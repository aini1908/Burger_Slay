<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BURGER SLAY - Customize Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { 
            --burger-gold: #ffb43a; 
            --burger-dark: #212529; 
            --bg-light: #fdfbfc;
        }
        body { 
            background-color: #f7f9fa; 
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: #333;
        }
        .main-container {
            max-width: 900px;
            margin: 40px auto;
        }
        .order-card { 
            background: white; 
            border: none;
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.04); 
            overflow: hidden;
        }
        .burger-header-box {
            background: linear-gradient(135deg, #2c3e50, #1a252f);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--burger-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i {
            color: var(--burger-gold);
        }
        /* Custom Styling untuk Checkbox Topping */
        .topping-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }
        .topping-card {
            background: #fff;
            border: 2px solid #edf2f7;
            border-radius: 14px;
            padding: 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .topping-card:hover {
            border-color: var(--burger-gold);
            background-color: #fffdf9;
        }
        .form-check-input:checked + .form-check-label .topping-card {
            border-color: var(--burger-gold);
            background-color: #fff9f0;
        }
        .form-check-input {
            cursor: pointer;
            width: 1.25em;
            height: 1.25em;
        }
        .form-check-input:checked {
            background-color: var(--burger-gold);
            border-color: var(--burger-gold);
        }
        /* Kotak Catatan */
        .custom-textarea {
            border: 2px solid #edf2f7;
            border-radius: 14px;
            padding: 15px;
            resize: none;
            transition: all 0.2s ease;
        }
        .custom-textarea:focus {
            border-color: var(--burger-gold);
            box-shadow: 0 0 0 3px rgba(255, 180, 58, 0.15);
        }
        /* Total Box Sticky/Mewah */
        .total-sticky-box {
            background: #fff9e6;
            border: 2px dashed #ffe082;
            border-radius: 16px;
            padding: 20px;
        }
        .btn-submit-order {
            background: linear-gradient(135deg, #28a745, #218838);
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 14px;
            padding: 16px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.2);
        }
        .btn-submit-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(40, 167,  green, 0.3);
            background: linear-gradient(135deg, #218838, #1e7e34);
            color: white;
        }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="card order-card p-4 p-md-5">
        
        <div class="burger-header-box shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-md-3 text-center">
                    @if($menu->gambar_menu)
                        <img src="{{ asset('image/' . $menu->gambar_menu) }}" class="img-fluid floating" style="max-height: 140px; object-fit: contain; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));">
                    @else
                        <div class="text-white-50"><i class="fas fa-burger fa-4x"></i></div>
                    @endif
                </div>
                <div class="col-md-9 text-center text-md-start">
                    <span class="badge bg-warning text-dark mb-2 fw-bold px-3 py-2 rounded-pill">Premium Choice</span>
                    <h2 class="fw-bold mb-1 m-0">{{ $menu->nama_menu }}</h2>
                    <p class="mb-0 text-white-50 small mt-1">Base Price: <span class="text-warning fw-bold h5 ms-1">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</span></p>
                </div>
            </div>
        </div>

        <form action="/receipt" method="POST">
            @csrf
            <input type="hidden" name="nama_menu" value="{{ $menu->nama_menu }}">
            <input type="hidden" id="hargaDasar" value="{{ $menu->harga_menu }}">

            <div class="mb-4">
                <div class="section-title">
                    <i class="fas fa-plus-circle"></i> 1. Upgrade Your Toppings
                </div>
                
                <div class="topping-grid">
                    <label class="topping-card form-check" for="keju">
                        <input class="form-check-input topping-check me-3" type="checkbox" name="toppings[]" value="Slice of Cheese" data-price="5000" id="keju" onchange="hitungTotal()">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-cheese text-warning me-2"></i> Slice of Cheese</span>
                            <span class="text-muted small">+Rp 5.000</span>
                        </div>
                    </label>

                    <label class="topping-card form-check" for="patty">
                        <input class="form-check-input topping-check me-3" type="checkbox" name="toppings[]" value="Double Patty" data-price="10000" id="patty" onchange="hitungTotal()">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-meat text-danger me-2"></i> Double Patty</span>
                            <span class="text-muted small">+Rp 10.000</span>
                        </div>
                    </label>

                    <label class="topping-card form-check" for="telur">
                        <input class="form-check-input topping-check me-3" type="checkbox" name="toppings[]" value="Fried Egg" data-price="4000" id="telur" onchange="hitungTotal()">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-egg text-warning me-2"></i> Fried Egg</span>
                            <span class="text-muted small">+Rp 4.000</span>
                        </div>
                    </label>

                    <label class="topping-card form-check" for="saus_bbq"><input class="form-check-input topping-check me-3" type="checkbox" name="toppings[]" value="Premium BBQ Sauce" data-price="3000" id="saus_bbq" onchange="hitungTotal()">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-fire-alt text-orange me-2"></i> Premium BBQ Sauce</span>
                            <span class="text-muted small">+Rp 3.000</span>
                        </div>
                    </label>

                    <label class="topping-card form-check" for="onion_ring">
                        <input class="form-check-input topping-check me-3" type="checkbox" name="toppings[]" value="Crispy Onion Rings" data-price="3000" id="onion_ring" onchange="hitungTotal()">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-circle-notch text-success me-2"></i> Crispy Onion Rings</span>
                            <span class="text-muted small">+Rp 3.000</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="mb-5">
                <div class="section-title">
                    <i class="fas fa-pen-fancy"></i> 2. Special Notes
                </div>
                <textarea name="catatan" class="form-control custom-textarea" rows="3" placeholder="E.g., No onions, extra spicy sauce, well-done patty..."></textarea>
            </div>

           <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <div class="section-title mb-2">
                        <i class="fas fa-boxes"></i> 3. Select Quantity
                    </div>
                    <div class="d-flex align-items-center gap-3 bg-light p-2 rounded-3 border justify-content-center" style="max-width: 200px;">
                        <button type="button" class="btn btn-outline-dark btn-sm rounded-circle px-2" onclick="ubahQuantity(-1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="fw-bold h5 mb-0" id="quantityDisplay">1</span>
                        <input type="hidden" name="quantity" id="quantityInput" value="1">
                        <button type="button" class="btn btn-outline-dark btn-sm rounded-circle px-2" onclick="ubahQuantity(1)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="total-sticky-box d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase d-block fw-bold">Total Payment</span>
                            <span class="h3 fw-bold text-danger m-0" id="totalDisplay">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</span>
                        </div>
                        <i class="fas fa-wallet fa-2x text-warning opacity-50"></i>
                    </div>
                    <input type="hidden" name="total_pembayaran" id="totalInput" value="{{ $menu->harga_menu }}">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-submit-order w-100 py-3 btn-lg shadow">
                        Checkout & Save Order <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    function ubahQuantity(perubahan) {
        let qtnDisplay = document.getElementById('quantityDisplay');
        let qtnInput = document.getElementById('quantityInput');
        let currentQtn = parseInt(qtnDisplay.innerText);
        
        let newQtn = currentQtn + perubahan;
        if (newQtn < 1) newQtn = 1; // Mencegah quantity bernilai 0 atau minus
        
        qtnDisplay.innerText = newQtn;
        qtnInput.value = newQtn;
        
        hitungTotal(); // Hitung ulang total harga setelah quantity berubah
    }

    function hitungTotal() {
        let hargaAwal = parseInt(document.getElementById('hargaDasar').value);
        let totalTopping = 0;
        let quantity = parseInt(document.getElementById('quantityInput').value);
        
        let checkboxes = document.querySelectorAll('.topping-check:checked');
        checkboxes.forEach((cb) => {
            totalTopping += parseInt(cb.getAttribute('data-price'));
        });
        
        // Rumus Baru: (Harga Dasar + Topping) x Jumlah Burger
        let totalAkhir = (hargaAwal + totalTopping) * quantity;
        
        document.getElementById('totalDisplay').innerText = "Rp " + totalAkhir.toLocaleString('id-ID');
        document.getElementById('totalInput').value = totalAkhir;
    }
</script>
</body>
</html>