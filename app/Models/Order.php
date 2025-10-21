<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * [PERBAIKAN ADA DI SINI]
     *
     * Tentukan kolom mana saja yang boleh diisi
     * saat menggunakan Order::create().
     */
    protected $fillable = [
        'user_id',
        'service_id',
        'total_amount',
        'status',
        'phone',
    ];

    /**
     * (Opsional tapi sangat direkomendasikan)
     * Definisikan relasi ke model User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * (Opsional tapi sangat direkomendasikan)
     * Definisikan relasi ke model Service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}