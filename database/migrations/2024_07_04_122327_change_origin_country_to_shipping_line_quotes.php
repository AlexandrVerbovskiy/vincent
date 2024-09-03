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
            $table->unsignedBigInteger('origin_country_id')->nullable();
            $table->foreign('origin_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            $table->dropColumn('origin_country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropForeign('shipping_line_quotes_origin_country_id_foreign');
            $table->dropColumn('origin_country_id');

            $table->string('origin_country')->nullable();
        });
    }
};
