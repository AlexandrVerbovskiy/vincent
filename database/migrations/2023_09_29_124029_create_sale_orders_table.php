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
        Schema::create('sale_orders', function (Blueprint $table) {
            $table->id();

            $table->string('heading')->nullable();
            $table->string('title')->nullable();
            $table->string('contract_number')->nullable();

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

            $table->unsignedBigInteger('container_id')->nullable();
            $table->foreign('container_id')->references('id')
                ->on('containers')->nullOnDelete();

            $table->integer('unit_price')->nullable();

            $table->unsignedBigInteger('currency_id')->nullable();
            $table->foreign('currency_id')->references('id')
                ->on('currencies')->nullOnDelete();

            $table->unsignedBigInteger('unit_measure_id')->nullable();
            $table->foreign('unit_measure_id')->references('id')
                ->on('unit_measures')->nullOnDelete();

            $table->integer('total_value')->nullable();
            $table->integer('contract_value')->nullable();

            $table->unsignedBigInteger('port_discharge_id')->nullable();
            $table->foreign('port_discharge_id')->references('id')
                ->on('ports.php')->nullOnDelete();

            $table->unsignedBigInteger('port_destination_id')->nullable();
            $table->foreign('port_destination_id')->references('id')
                ->on('ports.php')->nullOnDelete();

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

            //   eta

            $table->date('shipment_schedule');

            $table->integer('loading_requirement');

            $table->unsignedBigInteger('seller_bank_id')->nullable();
            $table->foreign('seller_bank_id')->references('id')
                ->on('seller_banks')->nullOnDelete();

            $table->unsignedBigInteger('bl_instruction_id')->nullable();
            $table->foreign('bl_instruction_id')->references('id')
                ->on('bl_instructions')->nullOnDelete();

            $table->unsignedBigInteger('note_id')->nullable();
            $table->foreign('note_id')->references('id')
                ->on('notes')->nullOnDelete();

            $table->boolean('additional_conditions')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_orders');
    }
};
