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

            #row 1
            // export_beneficiary (seller)
            $table->unsignedBigInteger('export_beneficiary_id')->nullable();
            $table->foreign('export_beneficiary_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('export_declaration_number')->nullable();
            $table->string('prefix_invoice_number')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('import_permit_number')->nullable();

            $table->date('invoice_issue_date')->nullable();

            $table->string('contract_number')->nullable();
            $table->string('agent_reference')->nullable();
            $table->string('ss_co_bkg')->nullable();

            #row 2
            // consignee
            $table->unsignedBigInteger('consignee_id')->nullable();
            $table->foreign('consignee_id')->references('id')
                ->on('parties')->nullOnDelete();

            // buyer
            $table->unsignedBigInteger('buyer_id')->nullable();
            $table->foreign('buyer_id')->references('id')
                ->on('parties')->nullOnDelete();

            // shipping line (name)
            $table->unsignedBigInteger('shipping_company_id')->nullable();
            $table->foreign('shipping_company_id')->references('id')
                ->on('shipping_companies')->nullOnDelete();

            #row 3
            // notify party
            $table->unsignedBigInteger('notify_party_id')->nullable();
            $table->foreign('notify_party_id')->references('id')
                ->on('parties')->nullOnDelete();

            // vessel
            $table->unsignedBigInteger('vessel_id')->nullable();
            $table->foreign('vessel_id')->references('id')
                ->on('vessel_code_liners')->nullOnDelete();

            // port loading
            $table->unsignedBigInteger('port_loading_id')->nullable();
            $table->foreign('port_loading_id')->references('id')
                ->on('ports')->nullOnDelete();

            // port discharge
            $table->unsignedBigInteger('port_discharge_id')->nullable();
            $table->foreign('port_discharge_id')->references('id')
                ->on('ports')->nullOnDelete();

            // origin country
            $table->unsignedBigInteger('origin_country_id')->nullable();
            $table->foreign('origin_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            // destination country
            $table->unsignedBigInteger('destination_country_id')->nullable();
            $table->foreign('destination_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            $table->string('bl_mawb_number')->nullable();

            $table->text('terms_delivery_payment')->nullable();

            #row 4
            // final destination
            $table->unsignedBigInteger('final_destination_id')->nullable();
            $table->foreign('final_destination_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->float('insured_value',10,2)->nullable();

            #row 5
            //shipping mark
            $table->string('shipping_mark')->nullable();

            $table->string('packages')->nullable();

            # description of goods

            #row 6
            // unit measure
            $table->unsignedBigInteger('unit_measure_id')->nullable();
            $table->foreign('unit_measure_id')->references('id')
                ->on('unit_measures')->nullOnDelete();

            // product
            $table->unsignedBigInteger('commodity_id')->nullable();
            $table->foreign('commodity_id')->references('id')
                ->on('commodities')->nullOnDelete();

            // payment
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreign('payment_id')->references('id')
                ->on('payments')->nullOnDelete();

            // deposit_term
            $table->unsignedBigInteger('deposit_term_id')->nullable();
            $table->foreign('deposit_term_id')->references('id')
                ->on('payment_terms')->nullOnDelete();

            $table->float('unit_price',10,2)->nullable();
            $table->float('total_weight',10,3)->nullable();

            #row 7
            $table->smallInteger('gst')->nullable();

            // payment terms
            // ETA

            #row 8
            // bank details
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')
                ->on('banks')->nullOnDelete();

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
