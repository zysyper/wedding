<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class orders extends Model
{
    use HasFactory;

    // Nama tabel secara default akan menjadi 'orders', sudah sesuai.

    // Mengaktifkan mass assignment
    protected $fillable = [
        'order_number',
        'catalog_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'wedding_date',
        'total_price',
        'status',
    ];

    // Casting untuk tipe data tertentu
    protected $casts = [
        'wedding_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    // Relasi: Satu Order dimiliki oleh satu Catalog
    public function catalog(): BelongsTo
    {
        // Foreign Key: 'catalog_id', Owner Key: 'catalog_id'
        return $this->belongsTo(catalogs::class, 'catalog_id', 'catalog_id');
    }

    public static function generateOrderNumber()
    {
        $prefix = 'WO';
        $date = date('Ymd');
        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? (int)substr($lastOrder->order_number, -3) + 1 : 1;

        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
}
