<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('size');        // e.g. S, M, L, XL, 38, 39, 40, etc.
            $table->integer('stock')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'size']);
        });

        // Add size to carts
        Schema::table('carts', function (Blueprint $table) {
            $table->string('size')->nullable()->after('product_id');
        });

        // Add size to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->string('product_size')->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('product_size');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('size');
        });

        Schema::dropIfExists('product_sizes');
    }
};
