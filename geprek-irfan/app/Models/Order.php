<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const JENIS = ['dine_in' => 'Makan di tempat', 'online' => 'Order online'];
    public const STATUS_BELUM = 'belum_disiapkan';
    public const STATUS_SELESAI = 'selesai_disiapkan';

    protected $fillable = [
        'outlet_id', 'user_id', 'nomor_pesanan', 'jenis', 'nama_pelanggan', 'catatan',
        'status', 'status_diperbarui_at', 'status_diperbarui_oleh',
        'kesesuaian', 'catatan_pemeriksaan', 'diperiksa_oleh', 'diperiksa_at',
    ];

    protected $casts = [
        'status_diperbarui_at' => 'datetime',
        'diperiksa_at' => 'datetime',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalAttribute(): int
    {
        return (int) $this->items->sum(fn ($i) => $i->jumlah * $i->harga);
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === self::STATUS_SELESAI ? 'Selesai disiapkan' : 'Belum disiapkan';
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }
}
