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
        Schema::create('land_transport_quote_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_number');
            $table->string('site')->nullable();
            $table->string('suburb')->nullable();
            $table->string('equipment')->nullable();

            $table->decimal('transport_rate', 10, 2)->nullable();
            $table->decimal('wharf_fee', 10, 2)->nullable();
            $table->decimal('fuel_surcharge', 10, 2)->nullable();
            $table->decimal('energy_surcharge', 10, 2)->nullable();
            $table->decimal('booking_fee', 10, 2)->nullable();
            $table->decimal('container_chain_fee', 10, 2)->nullable();
            $table->decimal('other_fee', 10, 2)->nullable();
            $table->decimal('total_rate_before_au_gst', 10, 2)->nullable();
            $table->decimal('total_rate_after_au_gst', 10, 2)->nullable();

            $table->unsignedBigInteger('note_id')->nullable();
            $table->foreign('note_id')->references('id')->on('notes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('land_transport_quote_item');
    }
};
