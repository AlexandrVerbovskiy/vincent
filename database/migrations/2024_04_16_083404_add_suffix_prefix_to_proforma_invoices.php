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
        Schema::table('proforma_invoices', function (Blueprint $table) {
            $table->after('export_declaration_number', function (Blueprint $table) {
                $table->string('suffix_invoice_number')->nullable();
            });

            $table->after('invoice_number', function (Blueprint $table) {
                $table->string('prefix_invoice_number')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proforma_invoices', function (Blueprint $table) {
            $table->dropColumn('suffix_invoice_number');
            $table->dropColumn('prefix_invoice_number');
        });
    }
};
