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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('type_commodity');
            $table->string('product_code');
            $table->string('vendor_product_code')->nullable();
            $table->string('suppliers')->nullable();
            $table->string('hs_code')->nullable();
            $table->string('weight_uom')->nullable();
            $table->string('packing_uom')->nullable();

            $table->text('product_description')->nullable();
            $table->text('vendor_product_description')->nullable();

            $table->decimal('prices', 20, 2)->nullable();
            $table->decimal('unit_net_weight', 20, 2)->nullable();
            $table->decimal('unit_gross_weight', 20, 2)->nullable();

            // foreign keys
            $table->unsignedBigInteger('origin_country_id')->nullable();
            $table->foreign('origin_country_id')->references('id')
                ->on('countries')->onDelete('set null');

            $table->unsignedBigInteger('purchasing_currency_id')->nullable();
            $table->foreign('purchasing_currency_id')->references('id')
                ->on('currencies')->onDelete('set null');

            $table->unsignedBigInteger('selling_currency_id')->nullable();
            $table->foreign('selling_currency_id')->references('id')
                ->on('currencies')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
