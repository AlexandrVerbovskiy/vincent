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
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->after('commodity_id', function ($table) {
                $table->unsignedBigInteger('type_of_commodity_id')->nullable();
                $table->foreign('type_of_commodity_id')->references('id')->on('type_of_commodities')->nullOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropForeign('type_of_commodity_id');
            $table->dropColumn('type_of_commodity_id');
        });
    }
};
