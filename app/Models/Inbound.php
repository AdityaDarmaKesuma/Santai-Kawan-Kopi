<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inbound extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'jumlah_masuk', 'tanggal_masuk', 'supplier', 'keterangan'];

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
