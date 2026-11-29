<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'number',
    'user_id',
    'customer_name',
    'email',
    'phone',
    'address',
    'city',
    'postal_code',
    'country',
    'payment_method',
    'status',
    'subtotal',
    'shipping',
    'total',
    'notes',
])]
class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_DELIVERED => 'Delivered',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'paypal' => 'PayPal',
            'cod' => 'Cash on delivery',
            default => 'Card',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-400/20 dark:text-amber-300 dark:ring-amber-400/30',
            self::STATUS_PROCESSING => 'bg-sky-100 text-sky-800 ring-sky-600/20 dark:bg-sky-400/20 dark:text-sky-300 dark:ring-sky-400/30',
            self::STATUS_SHIPPED => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20 dark:bg-indigo-400/20 dark:text-indigo-300 dark:ring-indigo-400/30',
            self::STATUS_DELIVERED => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/20 dark:text-emerald-300 dark:ring-emerald-400/30',
            self::STATUS_CANCELLED => 'bg-red-100 text-red-800 ring-red-600/20 dark:bg-red-400/20 dark:text-red-300 dark:ring-red-400/30',
            default => 'bg-slate-100 text-slate-800 ring-slate-600/20 dark:bg-slate-400/20 dark:text-slate-300 dark:ring-slate-400/30',
        };
    }
}
