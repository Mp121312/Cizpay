<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantGmailConnection extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'gmail_email', 'refresh_token',
        'scopes', 'last_synced_at', 'last_history_id',
    ];

    protected $hidden = ['refresh_token'];

    protected function casts(): array
    {
        return [
            'refresh_token' => 'encrypted',
            'scopes' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function device(): BelongsTo { return $this->belongsTo(MerchantMobileDevice::class, 'device_id'); }
}
