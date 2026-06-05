<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('country')->nullable()->after('city');
            $table->string('zip_code')->nullable()->after('country');
            $table->decimal('subtotal', 10, 2)->default(0)->after('zip_code');
            $table->decimal('shipping_price', 10, 2)->default(0)->after('subtotal');
            $table->string('shipping_method')->nullable()->after('shipping_price');
            $table->string('payment_method')->nullable()->after('shipping_method');
            $table->dropColumn('total');
            $table->decimal('total', 10, 2)->default(0)->after('payment_method');
            $table->dropColumn('status');
            $table->enum('status', ['New', 'Accepted', 'Cancelled', 'Onshipping', 'Completed'])->default('New')->after('total');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['city', 'country', 'zip_code', 'subtotal', 'shipping_price', 'shipping_method', 'payment_method']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('product_id');
        });
    }
};
