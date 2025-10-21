<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Notifications\PembayaranBerhasil; // Import Notifikasi

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard utama Admin.
     */
    public function dashboard()
    {
        // Ambil data untuk dashboard, misal 5 pesanan terbaru
        $orders = Order::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', ['orders' => $orders]);
    }

    /**
     * Fungsi untuk konfirmasi pembayaran (yang memicu notifikasi).
     * Anda perlu buat Rute untuk ini, misal: Route::post('/admin/order/{order}/confirm', [AdminController::class, 'confirmPayment'])
     */
    public function confirmPayment(Order $order)
    {
        // 1. Ubah status pesanan
        $order->status = 'active';
        // (Opsional) Tetapkan tanggal kadaluarsa, misal 1 tahun dari sekarang
        // $order->expires_at = now()->addYear();
        $order->save();
        
        // 2. Ambil data user yang memesan
        $user = $order->user;
        
        // 3. KIRIM NOTIFIKASI KE USER!
        $user->notify(new PembayaranBerhasil($order));
        
        // 4. Redirect kembali ke halaman admin
        return redirect()->route('admin.dashboard')->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    /**
     * Menampilkan halaman manajemen user (Khusus Super Admin).
     */
    public function manageUsers()
    {
        // Cek lagi untuk Super Admin (meskipun sudah dilindungi middleware)
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Akses Ditolak');
        }

        // Ambil semua user, KECUALI diri sendiri
        $users = User::where('id', '!=', auth()->id())->get();
        
        return view('admin.manage_users', ['users' => $users]);
    }
    
    // Tambahkan fungsi lain di sini (CRUD Berita, Testimoni, dll)
    // public function manageAnnouncements() { ... }
    // public function manageTestimonials() { ... }
}