@extends('layouts.landing')

@section('content')

<section id="about" class="page-section hero-section reveal-on-scroll">
    <div class="hero-content">
        <h2>Selamat Datang di BITC Technopark</h2>
        <p>Solusi profesional untuk alamat bisnis Anda. Dapatkan kredibilitas dan fasilitas kantor premium tanpa biaya sewa yang mahal.</p>
        <a href="#" id="pesan-sekarang-hero-btn" class="btn btn-primary btn-lg">Pesan Layanan Sekarang</a>
    </div>
</section>

<section id="announcement" class="page-section bg-light reveal-on-scroll">
    <h2>Announcement</h2>
    <div class="container-md">
        @if($announcements->count() > 0)
            @foreach($announcements as $item)
                <div class="card announcement-card">
                    <h4>{{ $item->title }}</h4>
                    <p>{{ $item->content }}</p>
                    <small>Diposting: {{ $item->created_at->format('d M Y') }}</small>
                </div>
            @endforeach
        @else
            <p class="text-center">Tidak ada pengumuman saat ini.</p>
        @endif
    </div>
</section>

<section id="layanan" class="page-section">
    <h2>Layanan Virtual Office</h2> <div class="container-lg service-grid">
        @if($services->count() > 0)
            @foreach($services as $service)
                <div class="card service-card">
                    <h4>{{ $service->name }}</h4> 

                    <div class="price">
                        Rp {{ number_format($service->price) }}
                        <span>/ {{ $service->billing_cycle }}</span>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center">Layanan belum tersedia.</p>
        @endif
    </div>
</section>

<section id="testimoni" class="page-section bg-light reveal-on-scroll">
    <h2>Testimoni Klien</h2>
    <div class="container-md">
        @if($testimonials->count() > 0)
            @foreach($testimonials as $testi)
                <blockquote class="card testimonial-card">
                    <p>"{{ $testi->message }}"</p>
                    <footer>- {{ $testi->client_name }}</footer>
                </blockquote>
            @endforeach
        @else
            <p class="text-center">Belum ada testimoni.</p>
        @endif
    </div>
</section>

<section id="pesan-sekarang-footer" class="page-section cta-section reveal-on-scroll">
    <h2>Siap Memulai?</h2>
    <p style="max-width: 600px; margin-left: auto; margin-right: auto;">Gabung dengan puluhan klien kami dan dapatkan alamat kantor profesional Anda hari ini.</p>
    <a href="#" id="pesan-sekarang-bawah-btn" class="btn btn-light btn-lg">
        Pesan Sekarang
    </a>
</section>

@endsection


@push('page-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Siapkan IntersectionObserver
        const observerOptions = {
            root: null, // Menggunakan viewport browser
            threshold: 0.1 // Muncul saat 10% elemen terlihat
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                // 2. Jika elemen masuk ke layar
                if (entry.isIntersecting) {
                    // 3. Tambahkan kelas "is-visible"
                    entry.target.classList.add('is-visible');
                    // 4. Berhenti mengamati elemen ini (agar animasi tidak berulang)
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // 5. Ambil semua elemen yang ingin dianimasikan
        const elementsToReveal = document.querySelectorAll('.reveal-on-scroll');
        
        // 6. Amati setiap elemen
        elementsToReveal.forEach(el => {
            observer.observe(el);
        });
    });
</script>
@endpush