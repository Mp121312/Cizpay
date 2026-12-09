<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('merchant_gmail_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('merchant_mobile_devices')->cascadeOnDelete();
            $table->string('gmail_email', 255);
            // Laravel encrypted cast protects the refresh token at rest with APP_KEY.
            $table->longText('refresh_token');
            $table->json('scopes')->nullable();
            $table->string('last_history_id', 100)->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'device_id']);
            $table->index(['user_id', 'gmail_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_gmail_connections');
    }
};
