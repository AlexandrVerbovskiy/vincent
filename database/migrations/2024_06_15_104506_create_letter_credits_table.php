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
        Schema::create('letter_credits', function (Blueprint $table) {
            $table->id();

            $table->string('original_name');
            $table->string('original_url');

            $table->string('converted_name')->nullable();
            $table->string('converted_url')->nullable();

            $table->unsignedBigInteger('commercial_invoice_id')->nullable();
            $table->foreign('commercial_invoice_id')->references('id')
                ->on('commercial_invoices')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_credits');
    }
};
