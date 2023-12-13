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
        Schema::table('land_transport_quote_items', function (Blueprint $table) {
            $table->decimal('transport_rate', 30, 2)->nullable()->change();
            $table->decimal('wharf_fee', 30, 2)->nullable()->change();;
            $table->decimal('fuel_surcharge', 30, 2)->nullable()->change();;
            $table->decimal('energy_surcharge', 30, 2)->nullable()->change();;
            $table->decimal('booking_fee', 30, 2)->nullable()->change();;
            $table->decimal('container_chain_fee', 30, 2)->nullable()->change();;
            $table->decimal('other_fee', 30, 2)->nullable()->change();;
            $table->decimal('total_rate_before_au_gst', 30, 2)->nullable()->change();;
            $table->decimal('total_rate_after_au_gst', 30, 2)->nullable()->change();;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('land_transport_quote_items', function (Blueprint $table) {
            $table->decimal('transport_rate', 10, 2)->nullable();
            $table->decimal('wharf_fee', 10, 2)->nullable();
            $table->decimal('fuel_surcharge', 10, 2)->nullable();
            $table->decimal('energy_surcharge', 10, 2)->nullable();
            $table->decimal('booking_fee', 10, 2)->nullable();
            $table->decimal('container_chain_fee', 10, 2)->nullable();
            $table->decimal('other_fee', 10, 2)->nullable();
            $table->decimal('total_rate_before_au_gst', 10, 2)->nullable();
            $table->decimal('total_rate_after_au_gst', 10, 2)->nullable();
        });
    }
};
