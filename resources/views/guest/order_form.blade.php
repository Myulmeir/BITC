@extends('layouts.landing')

@section('content')
<div class="order-page-container">
    <div class="order-page-layout">

        <div class="order-info-panel">
            <h3>Satu Langkah Lagi</h3>
            <p>Selesaikan pendaftaran untuk mengaktifkan layanan Virtual Office Anda. Akun Anda akan dibuat secara otomatis.</p>
            <hr>
            <ul class="steps-list">
                <li><strong>Langkah 1:</strong> Isi Data Diri & Perusahaan.</li>
                <li><strong>Langkah 2:</strong> Pilih Paket Layanan.</li>
                <li><strong>Langkah 3:</strong> Lakukan Pembayaran.</li>
            </ul>
            <p>Setelah pembayaran dikonfirmasi, Anda akan mendapatkan notifikasi dan layanan Anda akan aktif.</p>
        </div>

        <div class="order-form-card card">
            <h4>Form Pemesanan Virtual Office</h4>
            <p class="text-muted">Silakan isi data Anda dengan benar.</p>

            @if ($errors->any())
                <div class="alert-danger">
                    <strong>Oops! Ada yang salah:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('order.guest.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap Anda</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label for="company_name">Nama Perusahaan (Opsional)</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" value="{{ old('company_name') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>

                <div class="form-group">
                    <label for="service_id">Pilih Layanan</label>
                    <select name="service_id" id="service_id" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Tipe Layanan --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->name }} - (Rp {{ number_format($service->price) }}/{{$service->billing_cycle}})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    Buat Pesanan & Lanjutkan Pembayaran
                </button>
            </form>
        </div>

    </div>
</div>
@endsection