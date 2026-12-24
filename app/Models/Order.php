<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'type',
        'status',
        'customer_name',
        'customer_phone',
        'subtotal',
        'shipping_cost',
        'voucher_code',
        'discount',
        'total',
        'shipping_address',
        'payment_method',
        'courier',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'paid' => 'Dibayar',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-800 border border-amber-200',
            'paid' => 'bg-sky-50 text-sky-800 border border-sky-200',
            'processing' => 'bg-indigo-50 text-indigo-800 border border-indigo-200',
            'shipped' => 'bg-purple-50 text-purple-800 border border-purple-200',
            'completed' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            'cancelled' => 'bg-rose-50 text-rose-800 border border-rose-200',
            default => 'bg-stone-100 text-stone-700',
        };
    }
}
