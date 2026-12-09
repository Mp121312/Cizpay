<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('merchant_mobile_devices') && ! Schema::hasColumn('merchant_mobile_devices', 'auto_verify_enabled')) {
            Schema::table('merchant_mobile_devices', function (Blueprint $table) {
                $table->boolean('auto_verify_enabled')->default(true)->after('token_hash');
            });
        }

        if (Schema::hasTable('merchant_mobile_notifications')) {
            Schema::table('merchant_mobile_notifications', function (Blueprint $table) {
                if (! Schema::hasColumn('merchant_mobile_notifications', 'source_type')) $table->string('source_type', 24)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'direction')) $table->string('direction', 16)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'amount')) $table->decimal('amount', 12, 2)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'transaction_reference')) $table->string('transaction_reference', 40)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'payer_name')) $table->string('payer_name', 100)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'match_status')) $table->string('match_status', 32)->default('unmatched');
                if (! Schema::hasColumn('merchant_mobile_notifications', 'matched_order_no')) $table->string('matched_order_no', 32)->nullable();
                if (! Schema::hasColumn('merchant_mobile_notifications', 'match_note')) $table->string('match_note', 180)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('merchant_mobile_notifications')) {
            $drop = [];
            foreach (['source_type', 'direction', 'amount', 'transaction_reference', 'payer_name', 'match_status', 'matched_order_no', 'match_note'] as $column) {
                if (Schema::hasColumn('merchant_mobile_notifications', $column)) $drop[] = $column;
            }
            if ($drop) Schema::table('merchant_mobile_notifications', fn (Blueprint $table) => $table->dropColumn($drop));
        }
        if (Schema::hasTable('merchant_mobile_devices') && Schema::hasColumn('merchant_mobile_devices', 'auto_verify_enabled')) {
            Schema::table('merchant_mobile_devices', fn (Blueprint $table) => $table->dropColumn('auto_verify_enabled'));
        }
    }
};
