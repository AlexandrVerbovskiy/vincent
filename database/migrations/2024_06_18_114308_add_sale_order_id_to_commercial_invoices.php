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
        Schema::table('commercial_invoices', function (Blueprint $table) {
            // sale_order_id
            $table->unsignedBigInteger('sale_order_id')->nullable();
            $table->foreign('sale_order_id')
                ->references('id')
                ->on('sale_orders')
                ->onDelete('cascade');

            // shipment_id
            $table->unsignedBigInteger('shipment_id')->nullable();
            $table->foreign('shipment_id')
                ->references('id')
                ->on('shipments')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commercial_invoices', function (Blueprint $table) {
            $table->dropForeign('commercial_invoices_sale_order_id_foreign');
            $table->dropColumn('sale_order_id');

            $table->dropForeign('commercial_invoices_shipment_id_foreign');
            $table->dropColumn('shipment_id');
        });
    }
};
