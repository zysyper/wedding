<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class settings extends Model
{
    use HasFactory;

    // Nama tabel secara default akan menjadi 'settings', sudah sesuai.

    // Mengaktifkan mass assignment
    protected $fillable = [
        'website_name',
        'phone_number1',
        'phone_number2',
        'email1',
        'email2',
        'address',
        'maps',
        'logo',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'header_bussines_hour',
        'time_bussines_hour',
    ];
}
