<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'category', // <--- PENTING: Kolom baru ini wajib ada disini
        'type',
        'description',
        'date_event',
        'location',
        'contact_info',
        'image_path',
        'status',
    ];

    /**
     * Relasi ke User (Setiap barang dimiliki 1 user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}