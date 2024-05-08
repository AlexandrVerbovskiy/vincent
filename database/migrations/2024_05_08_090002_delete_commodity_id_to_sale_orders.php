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
        Schema::table('sale_orders', function (Blueprint $table) {
            $table->dropForeign('sale_orders_commodity_id_foreign');
            $table->dropForeign('sale_orders_type_of_commodity_id_foreign');
            $table->dropColumn('commodity_id');
            $table->dropColumn('type_of_commodity_id');
            $table->dropColumn('quantity');
            $table->dropColumn('unit_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_orders', function (Blueprint $table) {
            //
        });
    }
};
