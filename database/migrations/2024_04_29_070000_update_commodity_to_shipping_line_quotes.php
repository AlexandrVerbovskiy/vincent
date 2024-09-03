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
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropForeign('shipping_line_quotes_commodity_id_foreign');
            $table->dropColumn('commodity_id');

            $table->unsignedBigInteger('commodity_type_id')->nullable();
            $table->foreign('commodity_type_id')->references('id')
                ->on('type_of_commodities')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            //
        });
    }
};
