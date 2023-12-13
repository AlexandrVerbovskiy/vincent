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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->string('booking_number')->nullable();

            $table->unsignedBigInteger('shipping_line_quote_id')->nullable();
            $table->foreign('shipping_line_quote_id')->references('id')
                ->on('shipping_line_quotes')->nullOnDelete();

            $table->unsignedBigInteger('container_id')->nullable();
            $table->foreign('container_id')->references('id')
                ->on('containers')->nullOnDelete();

            $table->integer('containers_number')->nullable();

            $table->string('booking_status')->nullable();

            $table->unsignedBigInteger('commodity_id')->nullable();
            $table->foreign('commodity_id')->references('id')
                ->on('commodities')->nullOnDelete();

            $table->unsignedBigInteger('origin_place_id')->nullable();
            $table->foreign('origin_place_id')->references('id')
                ->on('countries')->nullOnDelete();

            $table->unsignedBigInteger('port_loading_id')->nullable();
            $table->foreign('port_loading_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->unsignedBigInteger('first_discharge_port_id')->nullable();
            $table->foreign('first_discharge_port_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->unsignedBigInteger('port_destination_id')->nullable();
            $table->foreign('port_destination_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->unsignedBigInteger('empty_depot_id')->nullable();
            $table->foreign('empty_depot_id')->references('id')
                ->on('depots')->nullOnDelete();

            $table->unsignedBigInteger('terminal_id')->nullable();
            $table->foreign('terminal_id')->references('id')
                ->on('terminals')->nullOnDelete();

            $table->unsignedBigInteger('vessel_id')->nullable();
            $table->foreign('vessel_id')->references('id')
                ->on('vessel_code_liners')->nullOnDelete();

            $table->string('voyage_number')->nullable();

            $table->date('si_cutoff')->nullable();
            $table->date('vgm_cutoff')->nullable();
            $table->date('fcl_cutoff')->nullable();
            $table->date('estimated_departure_date')->nullable();
            $table->date('cargo_cutoff')->nullable();

            // ETA (many to many)

            //  rate -> reference to shipping quote

            $table->unsignedBigInteger('shipper_id')->nullable();
            $table->foreign('shipper_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('consignee_id')->nullable();
            $table->foreign('consignee_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('notify_party_id')->nullable();
            $table->foreign('notify_party_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
