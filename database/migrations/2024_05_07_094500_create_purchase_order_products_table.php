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
        Schema::create('purchase_order_products', function (Blueprint $table) {
            $table->id();

            //  sale_order_id
            $table->unsignedBigInteger('purchase_order_id')->nullable();
            $table->foreign('purchase_order_id')->references('id')
                ->on('purchase_orders')->nullOnDelete();

            //  product_id
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')
                ->on('products')->nullOnDelete();

            //  type_of_commodity_id
            $table->unsignedBigInteger('type_of_commodity_id')->nullable();
            $table->foreign('type_of_commodity_id')->references('id')
                ->on('type_of_commodities')->nullOnDelete();

            $table->integer('quantity')->nullable();
            $table->float('unit_price')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_products');
    }
};
