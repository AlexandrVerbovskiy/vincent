<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('type_commodity');
            $table->dropColumn('suppliers');

            $table->after('id', function ($table) {
                $table->string('name')->nullable();
            });

            // type of commodity
            $table->unsignedBigInteger('type_commodity_id')->nullable();
            $table->foreign('type_commodity_id')->references('id')
                ->on('type_of_commodities')->onDelete('set null');

            // supplier
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')
                ->on('partners')->onDelete('set null');

            // unit_measure
            $table->after('weight_uom', function ($table) {
                $table->unsignedBigInteger('unit_measure_id')->nullable();
                $table->foreign('unit_measure_id')->references('id')
                    ->on('unit_measures')->onDelete('set null');
            });

            $table->float('weight_uom')->nullable()->change();
            $table->renameColumn('prices', 'price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('type_commodity')->nullable();
            $table->string('suppliers')->nullable();

            $table->dropForeign('type_commodity_id');
            $table->dropColumn('type_commodity_id');

            $table->dropForeign('supplier_id');
            $table->dropColumn('supplier_id');

            $table->dropForeign('unit_measure_id');
            $table->dropColumn('unit_measure_id');

            $table->string('weight_uom')->nullable()->change();

            $table->renameColumn('price', 'prices');
        });
    }
};
