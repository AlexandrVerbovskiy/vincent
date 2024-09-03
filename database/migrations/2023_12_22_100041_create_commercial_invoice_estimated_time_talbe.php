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
        Schema::create('commercial_invoice_estimated_time', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('commercial_invoice_id');
            $table->unsignedBigInteger('estimated_time_id');

            $table->foreign('commercial_invoice_id')->references('id')->on('commercial_invoices')->onDelete('cascade');
            $table->foreign('estimated_time_id')->references('id')->on('estimated_time_accomplishments')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_invoice_estimated_time');
    }
};
