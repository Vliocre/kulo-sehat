<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PremiumPayment extends Model
{
    public const PENDING = 'pending';

    public const PAID = 'paid';

    public const EXPIRED = 'expired';

    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id', 'doctor_id', 'order_id', 'plan', 'plan_name', 'days', 'amount',
        'status', 'checkout_url', 'checkout_token', 'expires_at', 'paid_at',
    ];

    protected $hidden = ['checkout_token'];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'doctor_id' => 'integer',
            'days' => 'integer',
            'amount' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'order_id';
    }
}
