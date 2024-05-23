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
        Schema::create('commercial_invoice_certificate', function (Blueprint $table) {
            $table->id();

            //  commercial invoice id
            $table->unsignedBigInteger('commercial_invoice_id')->nullable();
            $table->foreign('commercial_invoice_id')->references('id')
                ->on('commercial_invoices')->nullOnDelete();

            //  certificate id
            $table->unsignedBigInteger('certificate_id')->nullable();
            $table->foreign('certificate_id')->references('id')
                ->on('certificates')->nullOnDelete();

            $table->string('pdf_url')->nullable();
            $table->string('docx_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_invoice_certificate');
    }
};
