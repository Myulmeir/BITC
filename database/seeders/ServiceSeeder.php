<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service; // <-- [PENTING] Import modelnya

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama (jika ada)
        Service::truncate();

        // Masukkan data baru
        Service::create([
            'name' => 'Type 1',
            'price' => 500000,
\        ]);

        Service::create([
            'name' => 'Type 2',
            'price' => 850000,
        ]);

        Service::create([
            'name' => 'Type 3',
            'price' => 1100000,
        ]);

        Service::create([
            'name' => 'Type 4',
            'price' => 1500000,
        ]);
    }
}