<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('estimated_arrival_at')->nullable()->after('shipped_at');
            $table->timestamp('refund_requested_at')->nullable()->after('delivered_at');
            $table->text('refund_reason')->nullable()->after('refund_requested_at');
            $table->string('refund_proof')->nullable()->after('refund_reason');
            $table->string('refund_status')->nullable()->after('refund_proof'); // pending, approved, rejected
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'estimated_arrival_at',
                'refund_requested_at',
                'refund_reason',
                'refund_proof',
                'refund_status',
            ]);
        });
    }
};
