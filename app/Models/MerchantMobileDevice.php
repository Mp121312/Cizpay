<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MerchantMobileDevice extends Model
{
    protected $fillable = ['user_id', 'device_name', 'token_hash', 'last_seen_at', 'revoked_at', 'auto_verify_enabled'];
    protected function casts(): array { return ['last_seen_at' => 'datetime', 'revoked_at' => 'datetime', 'auto_verify_enabled' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function notifications(): HasMany { return $this->hasMany(MerchantMobileNotification::class, 'device_id'); }
}
