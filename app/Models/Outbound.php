<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outbound extends Model
{
    use HasFactory;

    // Menggunakan nama kolom asli Anda: jumlah_keluar
    protected $fillable = ['user_id', 'product_id', 'jumlah_keluar', 'tanggal_keluar', 'keterangan'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Pengguna (Owner/Staf) yang mencatat transaksi ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
