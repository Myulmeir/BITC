@extends('layouts.guest')

@section('content')
    <h2>Form Pemesanan Virtual Office</h2>
    <p>Silakan isi data Anda. Akun baru akan dibuatkan otomatis.</p>
    
    <form action="{{ route('order.guest.store') }}" method="POST">
        @csrf
        
        <label for="name">Nama Lengkap:</label>
        <input type="text" id="name" name="name" required>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="phone">Nomor HP:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="service">Pilih Layanan:</label>
        <select name="service_id" id="service" required>
            <option value="1">Paket Virtual Office Basic</option>
            <option value="2">Paket Virtual Office Premium</option>
        </select>
        
        <button type="submit">Buat Pesanan & Bayar</button>
    </form>
@endsection