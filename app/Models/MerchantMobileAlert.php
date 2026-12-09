<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantMobileAlert extends Model
{
    protected $fillable = ['user_id', 'order_id', 'alert_type', 'triggered_at', 'alert_at', 'acknowledged_at', 'resolved_at'];
    protected function casts(): array { return ['triggered_at' => 'datetime', 'alert_at' => 'datetime', 'acknowledged_at' => 'datetime', 'resolved_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
}
