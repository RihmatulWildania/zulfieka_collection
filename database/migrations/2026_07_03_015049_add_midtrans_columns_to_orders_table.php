<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('snap_token')->nullable()->after('midtrans_order_id');

            $table->string('transaction_id')->nullable()->after('snap_token');

            $table->string('payment_type')->nullable()->after('transaction_id');

            $table->string('fraud_status')->nullable()->after('payment_type');

            $table->timestamp('transaction_time')->nullable()->after('fraud_status');

            $table->timestamp('settlement_time')->nullable()->after('transaction_time');

        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'snap_token',
                'transaction_id',
                'payment_type',
                'fraud_status',
                'transaction_time',
                'settlement_time'
            ]);

        });
    }
};