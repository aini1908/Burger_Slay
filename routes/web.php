<?php

use App\Models\Menu;
use App\Models\User; 
use App\Models\Order; // <-- 1. TAMBAHAN: Pintu untuk Model Order agar bisa menyimpan transaksi
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 

// 1. Halaman Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Tampilan Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Process Login action
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/menu');
    }

    return back()->with('loginError', 'Login gagal! Periksa email atau password Anda.');
});

// 3. Halaman Daftar Menu Utama (Setelah Berhasil Login)
Route::get('/menu', function () {
    $menus = Menu::all();
    return view('menu', compact('menus'));
})->middleware('auth');

// 4. Halaman Kustomisasi Topping & Catatan Khusus
Route::get('/order/{id}', function ($id) {
    $menu = Menu::findOrFail($id);
    return view('custom_order', compact('menu'));
})->middleware('auth');

// 5. UBAH DI SINI: Sekarang memproses kustomisasi, MENYIMPAN KE MYSQL, lalu menampilkan struk
Route::post('/receipt', function (Request $request) {
    // Menggabungkan array topping jadi string teks biasa (misal: "Fried Egg, Double Patty")
    $toppingsString = $request->toppings ? implode(', ', $request->toppings) : 'No Extra Topping';

    // Perintah memasukkan data belanjaan ke database MySQL
    $order = Order::create([
        'user_id' => Auth::id(), // Mengambil ID user yang sedang login
        'nama_menu' => $request->nama_menu,
        'toppings' => $toppingsString,
        'catatan' => $request->catatan ?? '-',
        'quantity' => $request->quantity ?? 1, // Menyimpan jumlah burger yang dibeli
        'total_pembayaran' => $request->total_pembayaran,
    ]);

    return view('receipt', [
        'nama_menu' => $order->nama_menu,
        'toppings' => $request->toppings, // Tetap dikirim array untuk looping list di struk
        'catatan' => $order->catatan,
        'quantity' => $order->quantity, // Mengirim quantity ke struk
        'total_pembayaran' => $order->total_pembayaran,
    ]);
})->middleware('auth');

// 6. Menampilkan Halaman Register
Route::get('/register', function () {
    return view('register');
});

// 7. Memproses Pendaftaran Akun Baru ke Database
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password), 
    ]);

    return redirect('/login')->with('loginError', 'Registrasi berhasil! Silahkan login.');
});


// ===================================================
// 2. TAMBAHAN: RUTE HALAMAN RIWAYAT PESANAN BARU KAMU
// ===================================================

// 8. Halaman Riwayat Pesanan ("Pesanan Saya")
Route::get('/pesanan-saya', function () {
    // Mengambil data transaksi khusus milik user yang sedang aktif login saja
    $orders = Order::where('user_id', Auth::id())->latest()->get();
    return view('history', compact('orders'));
})->middleware('auth');