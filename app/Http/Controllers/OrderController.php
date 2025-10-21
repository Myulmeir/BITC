<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Service; // Pastikan Anda import model Service
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class OrderController extends Controller
{
    /**
     * Menampilkan form pemesanan untuk guest.
     */
    public function createGuestOrder()
    {
        // Ambil data layanan untuk ditampilkan di form <select>
        $services = Service::all(); 
        
        return view('guest.order_form', ['services' => $services]);
    }

    /**
     * Menyimpan pesanan dari guest, membuat user baru, dan menampilkan receipt.
     */
    public function storeGuestOrder(Request $request)
    {
        // 1. Validasi data input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'min:10'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        // 2. Ambil detail layanan untuk mendapatkan harga
        $service = Service::find($request->service_id);

        // 3. Buat Akun User Baru
        // Kita buatkan password acak, user bisa "forgot password" nanti
        $randomPassword = Str::random(10);
        
        $user = User::create([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'password' => Hash::make($randomPassword),
            'role' => 'user', // Langsung jadi 'user'
        ]);

        // (Opsional) Langsung loginkan user yang baru dibuat
        // auth()->login($user);

        // 4. Buat Pesanan (Order)
        $order = Order::create([
            'user_id' => $user->id,
            'service_id' => $request->service_id,
            'total_amount' => $service->price, // Ambil harga dari database
            'status' => 'pending', // Status awal
            'phone' => $request->phone, // Simpan nomor telepon pesanan
        ]);

        // 5. Buat Barcode/QR Code Pembayaran
        // Ini adalah simulasi QR. Untuk produksi, gunakan Payment Gateway.
        $paymentData = "BAYAR-INVOICE-" . $order->id . "-JUMLAH-" . $order->total_amount;
        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($paymentData);

        // 6. Tampilkan halaman receipt
        // Kita simpan URL QR di session agar bisa diakses di halaman receipt
        return redirect()->route('order.receipt', ['order' => $order->id])
                         ->with('qrCode', $qrCodeUrl);
    }

    /**
     * Menampilkan halaman receipt (kwitansi) dan QR Code.
     */
    public function showReceipt(Order $order)
    {
        // Ambil URL QR code dari session
        $qrCode = session('qrCode');

        // Jika user me-refresh halaman (session hilang), buat ulang QR-nya
        if (!$qrCode) {
            $service = $order->service; // Asumsi ada relasi di model Order
            $paymentData = "BAYAR-INVOICE-" . $order->id . "-JUMLAH-" . $order->total_amount;
            $qrCode = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($paymentData);
        }

        return view('guest.receipt', [
            'order' => $order,
            'qrCode' => $qrCode
        ]);
    }
}