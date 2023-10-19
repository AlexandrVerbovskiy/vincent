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
            $table->date('rate_start_date')->nullable();
            $table->date('rate_end_date')->nullable();
            $table->string('quote_contract_reference')->nullable();
            $table->string('routing_party')->nullable();
            $table->string('origin_country')->nullable();
            $table->string('load_port_code')->nullable();
            $table->string('load_port_name')->nullable();
            $table->string('transshipment_port_code')->nullable();
            $table->string('transshipment_port_name')->nullable();
            $table->string('destination_port_code')->nullable();
            $table->string('destination_country')->nullable();
            $table->string('free_time_port_of_loading')->nullable();
            $table->string('commodity')->nullable();
            $table->string('container_size')->nullable();
            $table->string('container_type')->nullable();

            $table->string('rate_types')->nullable();
            $table->string('per_container_shipment')->nullable();
            $table->string('currency')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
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
