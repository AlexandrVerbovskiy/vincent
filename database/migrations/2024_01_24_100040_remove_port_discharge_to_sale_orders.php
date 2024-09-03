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
            $table->dropForeign('sale_orders_port_discharge_id_foreign');
            $table->dropColumn('port_discharge_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('port_discharge_id')->nullable();
            $table->foreign('port_discharge_id')->references('id')
                ->on('ports')->nullOnDelete();
        });
    }
};
