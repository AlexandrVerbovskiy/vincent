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
            $table->unsignedBigInteger('charge_unit_id')->nullable();
            $table->foreign('charge_unit_id')->references('id')
                ->on('charge_units')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropForeign('charge_unit_id');
            $table->dropColumn('charge_unit_id');
        });
    }
};
