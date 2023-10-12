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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->nullable();
            $table->string('po_number')->nullable();
            $table->date('contract_date')->nullable();

            $table->unsignedBigInteger('buyer_id')->nullable();
            $table->foreign('buyer_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('seller_id')->nullable();
            $table->foreign('seller_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('commodity_id')->nullable();
            $table->foreign('commodity_id')->references('id')
                ->on('commodities')->nullOnDelete();

            $table->integer('quantity')->nullable();
            $table->integer('quantity_tolerance')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();

            $table->unsignedBigInteger('origin_country_id')->nullable();
            $table->foreign('origin_country_id')->references('id')
                ->on('countries')->nullOnDelete();

            $table->foreign('currency_id')->references('id')
                ->on('currencies')->nullOnDelete();

            $table->unsignedBigInteger('unit_measure_id')->nullable();
            $table->foreign('unit_measure_id')->references('id')
                ->on('unit_measures')->nullOnDelete();
            $table->timestamps();

            $table->unsignedBigInteger('incoterm_id')->nullable();
            $table->foreign('incoterm_id')->references('id')
                ->on('incoterms')->nullOnDelete();

            $table->unsignedBigInteger('packing_id')->nullable();
            $table->foreign('packing_id')->references('id')
                ->on('packings')->nullOnDelete();

            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreign('payment_id')->references('id')
                ->on('payments')->nullOnDelete();

            $table->unsignedBigInteger('payment_term_id')->nullable();
            $table->foreign('payment_term_id')->references('id')
                ->on('payment_terms')->nullOnDelete();

            $table->unsignedBigInteger('port_loading_id')->nullable();
            $table->foreign('port_loading_id')->references('id')
                ->on('ports')->nullOnDelete();

            $table->date('latest_date_shipment')->nullable();

            $table->integer('loading')->nullable();

            // contract_terms

            $table->unsignedBigInteger('note_id')->nullable();
            $table->foreign('note_id')->references('id')
                ->on('notes')->nullOnDelete();

            //            attachments

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
