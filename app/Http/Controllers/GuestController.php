<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// [PENTING] Import model-model Anda
use App\Models\Announcement; 
use App\Models\Service;
use App\Models\Testimonial;

class GuestController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Landing Page)
     */
    public function home()
    {
        // Ambil semua data yang dibutuhkan
        $announcements = Announcement::latest()->take(3)->get(); // Cth: 3 terbaru
        $services = Service::all();
        $testimonials = Testimonial::latest()->get();
        
        // Kirim semua data ke satu view, misal 'guest.home'
        return view('guest.home', [
            'announcements' => $announcements,
            'services' => $services,
            'testimonials' => $testimonials,
        ]);
    }

    // [HAPUS] Fungsi-fungsi ini tidak diperlukan lagi
    // public function about() { ... }
    // public function announcement() { ... }
    // public function layanan() { ... }
    // public function testimoni() { ... }
}