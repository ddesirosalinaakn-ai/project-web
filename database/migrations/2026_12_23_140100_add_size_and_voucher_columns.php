<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->string('size', 10)->default('M')->after('product_id');
            $table->dropUnique(['user_id', 'product_id']);
            $table->unique(['user_id', 'product_id', 'size']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('size', 10)->nullable()->after('product_name');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('voucher_code', 30)->nullable()->after('shipping_cost');
            $table->decimal('discount', 12, 2)->default(0)->after('voucher_code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['voucher_code', 'discount']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('size');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'product_id', 'size']);
            $table->unique(['user_id', 'product_id']);
            $table->dropColumn('size');
        });
    }
};
