<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class catalogs extends Model
{
    use HasFactory;

    // Nama tabel secara default akan menjadi 'catalogs', sudah sesuai.
    // Menentukan primary key karena bukan 'id'
    protected $primaryKey = 'catalog_id';
    public $incrementing = true;           // pastikan auto increment
    protected $keyType = 'int';            // tipe key


    // Mengaktifkan mass assignment untuk semua field (kecuali primary key)
    protected $fillable = [
        'name',
        'images',
        'description',
        'price',
    ];

    // Relasi: Satu Catalog memiliki banyak Orders
    public function orders(): HasMany
    {
        return $this->hasMany(orders::class, 'catalog_id', 'catalog_id');
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
    }
}
