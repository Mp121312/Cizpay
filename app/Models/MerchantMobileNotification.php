<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantMobileNotification extends Model
{
    protected $fillable = ['user_id', 'device_id', 'event_id', 'source_package', 'source_app', 'title', 'body', 'received_at', 'source_type', 'direction', 'amount', 'transaction_reference', 'payer_name', 'match_status', 'matched_order_no', 'match_note'];
    protected function casts(): array { return ['received_at' => 'datetime', 'amount' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function device(): BelongsTo { return $this->belongsTo(MerchantMobileDevice::class, 'device_id'); }
}
