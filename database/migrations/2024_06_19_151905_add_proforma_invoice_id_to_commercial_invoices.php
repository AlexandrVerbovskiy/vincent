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
        Schema::table('commercial_invoices', function (Blueprint $table) {
            // proforma_invoice_id
            $table->unsignedBigInteger('proforma_invoice_id')->nullable();
            $table->foreign('proforma_invoice_id')
                ->references('id')
                ->on('proforma_invoices')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commercial_invoices', function (Blueprint $table) {
            $table->dropForeign('commercial_invoices_proforma_invoice_id_foreign');
            $table->dropColumn('proforma_invoice_id');
        });
    }
};
