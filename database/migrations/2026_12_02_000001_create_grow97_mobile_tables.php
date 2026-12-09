<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('merchant_mobile_devices', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('device_name', 100); $table->char('token_hash', 64)->unique();
            $table->timestamp('last_seen_at')->nullable(); $table->timestamp('revoked_at')->nullable();
            $table->timestamps(); $table->index(['user_id', 'revoked_at']);
        });
        Schema::create('merchant_mobile_pair_codes', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->char('code_hash', 64)->unique(); $table->timestamp('expires_at'); $table->timestamp('used_at')->nullable();
            $table->timestamps(); $table->index(['user_id', 'expires_at', 'used_at']);
        });
        Schema::create('merchant_mobile_alerts', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->string('alert_type', 32); $table->timestamp('triggered_at'); $table->timestamp('alert_at');
            $table->timestamp('acknowledged_at')->nullable(); $table->timestamp('resolved_at')->nullable();
            $table->timestamps(); $table->index(['user_id', 'alert_at', 'acknowledged_at', 'resolved_at']);
        });
        Schema::create('merchant_mobile_notifications', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('merchant_mobile_devices')->cascadeOnDelete();
            $table->char('event_id', 64); $table->string('source_package', 190);
            $table->string('source_app', 100)->nullable(); $table->string('title', 300)->nullable();
            $table->text('body')->nullable(); $table->timestamp('received_at')->nullable(); $table->timestamps();
            $table->index(['user_id', 'received_at']);
            $table->unique(['device_id', 'event_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('merchant_mobile_notifications');
        Schema::dropIfExists('merchant_mobile_alerts');
        Schema::dropIfExists('merchant_mobile_pair_codes');
        Schema::dropIfExists('merchant_mobile_devices');
    }
};
