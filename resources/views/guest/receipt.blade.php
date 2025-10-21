@extends('layouts.landing')

@section('content')
<div class="receipt-page-container">
    <div class="card receipt-card">

        <div class="receipt-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <h2>Pemesanan Berhasil!</h2>
        <p class="receipt-subheading">
            Terima kasih, **{{ $order->user->name }}**. Akun Anda telah dibuat.<br>
            Silakan selesaikan pembayaran untuk mengaktifkan layanan Anda.
        </p>

        <div class="order-details">
            <h3>Detail Pesanan</h3>
            <ul>
                <li><span>No. Pesanan:</span> <strong>#{{ $order->id }}</strong></li>
                <li><span>Layanan:</span> <strong>{{ $order->service->name }}</strong></li>
                <li><span>Total:</span> <strong>Rp {{ number_format($order->total_amount) }}</strong></li>
            </ul>
        </div>

        <div class="qr-section">
            <h3>Scan untuk Membayar</h3>
            <p>Gunakan aplikasi bank atau e-wallet Anda untuk memindai QR di bawah ini.</p>

            <img src="{{ $qrCode }}" alt="QR Code Pembayaran">
        </div>

        <hr class_="receipt-divider">

        <div class="receipt-actions">
            <p>Setelah Anda berhasil melakukan pembayaran, silakan login ke akun Anda.</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                Saya Sudah Bayar, Lanjutkan ke Login
            </a>

            <small class="login-info">
                (Email Anda: {{ $order->user->email }}. Gunakan fitur "Lupa Password" pada halaman login jika Anda belum mengatur password.)
            </small>
        </div>

    </div>
</div>
@endsection