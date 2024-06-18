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
        Schema::table('proforma_invoices', function (Blueprint $table) {
            // sale_order_id
            $table->unsignedBigInteger('sale_order_id')->nullable();
            $table->foreign('sale_order_id')
                ->references('id')
                ->on('sale_orders')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proforma_invoices', function (Blueprint $table) {
            $table->dropForeign('proforma_invoices_sale_order_id_foreign');
            $table->dropColumn('sale_order_id');
        });
    }
};
