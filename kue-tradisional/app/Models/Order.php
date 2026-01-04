<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'session_id',
        'invoice_number',
        'customer_name',      // Sesuai migration
        'customer_phone',     // Sesuai migration
        'customer_email',     // Sesuai migration
        'customer_address',   // Sesuai migration
        'customer_district',  // Sesuai migration (ini kita isi dengan Kecamatan/Kota)
        'total_price',
        'payment_method',
        'status',
    ];

    // Relasi ke OrderItem
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
