<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITC Technopark Cimahi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <a href="{{ url('/#about') }}">
            <img src="{{ asset('assets/img/logo.jpg') }}" alt="Technopart Logo">
            </a>
        </div>
        <div class="nav-links">
            <a href="{{ url('/#about') }}">About</a>
            <a href="#announcement">Announcement</a>
            <a href="#layanan">Layanan</a>
            <a href="#testimoni">Testimoni</a>
            <a href="#" id="pesan-sekarang-btn">Pesan Sekarang</a> 
        </div>
    </nav>

    <div class="content-wrapper">
        @yield('content')
    </div>


    <div class="fab-widget-container" id="fab-widget">
        <div class="fab-menu">
            <a href="/contact" class="fab-item fab-contact" title="Hubungi Kami">
                <div class="fab-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </div>
            </a>
            <a href="#" id="pesan-widget-btn" class="fab-item fab-buy" title="Buy Virtual Office">
                <div class="fab-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
            </a>
            <a href="https://wa.me/62..." target="_blank" class="fab-item fab-whatsapp" title="Whatsapp Kami">
                <div class="fab-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3.091-3.091c-.34.02-.68.044-1.02.065-1.134.094-2.1-.847-2.1-1.98V12.193c0-.97.616-1.813 1.5-2.097A14.25 14.25 0 0012 6c-3.243 0-6.19 1.294-8.384 3.488C2.553 10.54 2 11.353 2 12.25v4.286c0 1.136.847 2.1 1.98 2.193.34.027-.68.052-1.02.072v3.091l-3.091-3.091c-.34.02-.68.044-1.02.065-1.134.094-2.1-.847-2.1-1.98V12.193c0-.97.616-1.813 1.5-2.097A14.25 14.25 0 0012 6c3.243 0 6.19 1.294 8.384 3.488z" />
                    </svg>
                </div>
            </a>
        </div>
        <button class="fab-main" id="fab-main-btn">
            <span class="fab-icon-plus">+</span>
        </button>
    </div>

    <div class="modal-overlay" id="booking-modal">
        <div class="modal-content">
            <span class="modal-close" id="modal-close-btn">&times;</span>
            <h3>Konfirmasi Pemesanan</h3>
            <p>Apakah Anda sudah punya akun?</p>
            <div class="modal-actions">
                <a href="/pesan-sekarang" class="btn btn-secondary">Belum, Buat Akun</a>
                <a href="{{ route('login') }}" class="btn btn-primary">Ya, Sudah Punya</a>
            </div>
        </div>
    </div>


    <script>
        // Ambil elemen modal
        const bookingModal = document.getElementById('booking-modal');
        const closeModalBtn = document.getElementById('modal-close-btn');

        // Fungsi untuk menampilkan modal
        function showBookingConfirmation(event) {
            event.preventDefault(); 
            bookingModal.classList.add('show');
        }

        // Fungsi untuk menyembunyikan modal
        function hideBookingConfirmation() {
            bookingModal.classList.remove('show');
        }

        // Terapkan fungsi TUTUP ke tombol close (X)
        if(closeModalBtn) {
            closeModalBtn.addEventListener('click', hideBookingConfirmation);
        }

        // Terapkan fungsi TUTUP saat klik di luar area modal (di overlay)
        if(bookingModal) {
            bookingModal.addEventListener('click', function(event) {
                if (event.target === bookingModal) {
                    hideBookingConfirmation();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {

            const fabWidget = document.getElementById('fab-widget');
            const fabMainBtn = document.getElementById('fab-main-btn');

            if (fabMainBtn) {
                fabMainBtn.addEventListener('click', function() {
                    fabWidget.classList.toggle('open');
                });
            }

            // --- Logika untuk Tombol Pemesanan ---
            // Kumpulkan semua tombol yang harus membuka modal
            const allBookingButtons = [
                document.getElementById('pesan-sekarang-btn'),      // Tombol di Navbar
                document.getElementById('pesan-widget-btn'),       // Tombol di menu FAB
                document.getElementById('pesan-sekarang-hero-btn'), // Tombol di Hero
                document.getElementById('pesan-sekarang-bawah-btn'), // Tombol di Footer CTA
                document.getElementById('pesan-footer-btn')         // Tombol di Footer
            ];

            // Tambahkan juga semua tombol "Pilih Paket" di kartu layanan
            document.querySelectorAll('.btn-pesan-layanan').forEach(button => {
                allBookingButtons.push(button);
            });

            // Pasang event listener ke setiap tombol
            allBookingButtons.forEach(button => {
                if (button) { // Cek jika tombolnya ada
                    button.addEventListener('click', showBookingConfirmation);
                }
            });

        });
    </script>

    @stack('page-scripts')

    <footer class="site-footer">
        <div class="footer-container">
            
            <div class="footer-column">
                <h3 class="footer-logo">BITC Technopark</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo voluptas placeat, provident dolores quos sint eveniet ipsum debitis impedit suscipit magni eaque voluptate qui veniam, illo harum repudiandae aliquid deleniti.</p>
            </div>

            <div class="footer-column">
                <h4>Link Cepat</h4>
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#announcement">Announcement</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="#" id="pesan-footer-btn">Pesan Sekarang</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Hubungi Kami</h4>
                <p>
                    <strong>Alamat:</strong><br>
                    Jl. HMS Mintareja Sarjana Hukum No.1, Baros, Kec. Cimahi Tengah, Kota Cimahi, Jawa Barat 40521
                </p>
                <p><strong>Telepon:</strong> 0812-2302-0029</p>
                
                <p><strong>Email:</strong></p> 
                
                <div class="social-links">
                    <a href="#" title="Facebook">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"></path></svg>
                    </a>
                    <a href="#" title="Instagram">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24"><path d="M12 2C8.7 2 8.3 2.02 7.1 2.08c-1.2 0.07-2 .27-2.7.57c-.7.3-1.4.7-2 1.3c-.6.6-1 1.2-1.3 2C.57 6.8.37 7.7.3 8.9c-.07 1.2-.08 1.6-.08 4.9s0.02 3.7 0.08 4.9c0.07 1.2 0.27 2 0.57 2.7c0.3.7 0.7 1.4 1.3 2c0.6.6 1.2 1 2 1.3c.7.3 1.5.5 2.7.57c1.2.07 1.6.08 4.9.08s3.7-0.02 4.9-0.08c1.2-0.07 2-0.27 2.7-0.57c0.7-0.3 1.4-0.7 2-1.3c0.6-.6 1-1.2 1.3-2c0.3-.7 0.5-1.5 0.57-2.7c0.07-1.2 0.08-1.6 0.08-4.9s-0.02-3.7-0.08-4.9c-0.07-1.2-0.27-2-0.57-2.7c-0.3-.7-0.7-1.4-1.3-2c-.6-.6-1.2-1-2-1.3c-.7-.3-1.5-.5-2.7-.57C15.7 2.02 15.3 2 12 2zM12 4c3.3 0 3.6 0.02 4.9 0.07c1.1 0.05 1.7 0.25 2.1 0.4c0.4 0.2 0.8 0.4 1.1 0.8c0.4 0.4 0.6 0.7 0.8 1.1c0.2 0.4 0.3 1 0.4 2.1c0.05 1.3 0.07 1.6 0.07 4.9s-0.02 3.6-0.07 4.9c-0.05 1.1-0.25 1.7-0.4 2.1c-0.2 0.4-0.4 0.8-0.8 1.1c-0.4 0.4-0.7 0.6-1.1 0.8c-0.4 0.2-1 0.3-2.1 0.4c-1.3 0.05-1.6 0.07-4.9 0.07s-3.6-0.02-4.9-0.07c-1.1-0.05-1.7-0.25-2.1-0.4c-0.4-0.2-0.8-0.4-1.1-0.8c-0.4-0.4-0.6-0.7-0.8-1.1c-0.2-0.4-0.3-1-0.4-2.1c-0.05-1.3-0.07-1.6-0.07-4.9s0.02-3.6 0.07-4.9c0.05-1.1 0.25-1.7 0.4-2.1c0.2-0.4 0.4-0.8 0.8 1.1c0.4-0.4 0.7-0.6 1.1-0.8c0.4-0.2 1-0.3 2.1-0.4C8.4 4.02 8.7 4 12 4zM12 9.3c-1.5 0-2.7 1.2-2.7 2.7s1.2 2.7 2.7 2.7s2.7-1.2 2.7-2.7S13.5 9.3 12 9.3zM12 16c-2.2 0-4-1.8-4-4s1.8-4 4-4s4 1.8 4 4S14.2 16 12 16zM16.8 8.2c-0.6 0-1-0.4-1-1s0.4-1 1-1s1 0.4 1 1S17.4 8.2 16.8 8.2z"></path></svg>
                    </a>
                    <a href="#" title="LinkedIn">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24"><path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14zM8.5 18H11v-6.5c0-.9.7-1.5 1.5-1.5s1.5.6 1.5 1.5V18h2.5v-7c0-2.2-1.8-4-4-4s-4 1.8-4 4v7zM5 10h2.5v8H5v-8zM6.2 6c-.9 0-1.7.7-1.7 1.7S5.3 9.4 6.2 9.4c.9 0 1.7-.7 1.7-1.7S7.1 6 6.2 6z"></path></svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} BITC Technopark Cimahi</p>
        </div>
    </footer>

</body>
</html>