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
        Schema::create('commercial_invoices', function (Blueprint $table) {
            $table->id();

            $table->string('logo')->nullable();
            $table->string('title')->nullable();
            $table->string('invoice_number')->nullable();
            $table->date('invoice_issue_date')->nullable();
            $table->string('contract_number')->nullable();

            // buyer
            $table->unsignedBigInteger('buyer_id')->nullable();
            $table->foreign('buyer_id')->references('id')
                ->on('parties')->nullOnDelete();

            // exporter
            $table->unsignedBigInteger('exporter_id')->nullable();
            $table->foreign('exporter_id')->references('id')
                ->on('parties')->nullOnDelete();

            // consignee
            $table->unsignedBigInteger('consignee_id')->nullable();
            $table->foreign('consignee_id')->references('id')
                ->on('parties')->nullOnDelete();

            // notify_party
            $table->unsignedBigInteger('notify_party_id')->nullable();
            $table->foreign('notify_party_id')->references('id')
                ->on('parties')->nullOnDelete();

            // shipping_company
            $table->unsignedBigInteger('shipping_company_id')->nullable();
            $table->foreign('shipping_company_id')->references('id')
                ->on('shipping_companies')->nullOnDelete();

            // origin_country
            $table->unsignedBigInteger('origin_country_id')->nullable();
            $table->foreign('origin_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            // destination_country
            $table->unsignedBigInteger('destination_country_id')->nullable();
            $table->foreign('destination_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            // BILL OF LADING //

            // incoterms (TERMS OF DELIVERY)
            $table->unsignedBigInteger('incoterm_id')->nullable();
            $table->foreign('incoterm_id')->references('id')
                ->on('incoterms')->nullOnDelete();

            // PAYMENT TERMS

            // vessel
            $table->unsignedBigInteger('vessel_id')->nullable();
            $table->foreign('vessel_id')->references('id')
                ->on('vessel_code_liners')->nullOnDelete();

            // port_loading
            $table->unsignedBigInteger('port_loading_id')->nullable();
            $table->foreign('port_loading_id')->references('id')
                ->on('ports')->nullOnDelete();

            // port_discharge
            $table->unsignedBigInteger('port_discharge_id')->nullable();
            $table->foreign('port_discharge_id')->references('id')
                ->on('ports')->nullOnDelete();

            // port_destination
            $table->unsignedBigInteger('port_destination_id')->nullable();
            $table->foreign('port_destination_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->decimal('insured_value',20,2)->nullable();
            $table->string('mark')->nullable();
            $table->integer('number_of_packing')->nullable();

            // unit_measure
            $table->unsignedBigInteger('unit_measure_id')->nullable();
            $table->foreign('unit_measure_id')->references('id')
                ->on('unit_measures')->nullOnDelete();

            $table->text('description_of_goods')->nullable();
            $table->decimal('net_cargo_weight', 10, 2)->nullable();
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('total_value', 12, 2)->nullable();
            $table->decimal('deposit_paid', 12, 2)->nullable();
            $table->decimal('balance_due', 12, 2)->nullable();

            //ETAS

            // bank
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')
                ->on('seller_banks')->nullOnDelete();

            $table->text('additional_information')->nullable();
            $table->string('lc_number')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_invoices');
    }
};
