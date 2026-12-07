<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'satuan',
        'stok',
        'stok_minimal',
    ];

    public function inbounds(): HasMany
    {
        return $this->hasMany(Inbound::class);
    }

    public function outbounds(): HasMany
    {
        return $this->hasMany(Outbound::class);
    }

    /**
     * Bahan baku yang perlu perhatian (stok habis atau di bawah/sama dengan batas minimal).
     *
     * @param  Builder<Product>  $query
     */
    public function scopePerluRestok(Builder $query): void
    {
        $query->whereColumn('stok', '<=', 'stok_minimal');
    }

    /**
     * Status stok tiga tingkat: Habis (0), Menipis (<= stok minimal), Aman.
     *
     * @return array{key: string, label: string, color: string}
     */
    public static function statusFor(int $stok, int $stokMinimal): array
    {
        if ($stok <= 0) {
            return ['key' => 'habis', 'label' => 'Habis', 'color' => 'danger'];
        }

        if ($stok <= $stokMinimal) {
            return ['key' => 'menipis', 'label' => 'Menipis', 'color' => 'warning'];
        }

        return ['key' => 'aman', 'label' => 'Aman', 'color' => 'success'];
    }

    /**
     * Status stok saat ini.
     *
     * @return array{key: string, label: string, color: string}
     */
    public function stockStatus(): array
    {
        return self::statusFor((int) $this->stok, (int) $this->stok_minimal);
    }
}
