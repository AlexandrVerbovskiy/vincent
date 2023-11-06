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
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->after('amount',function ($table){

                $table->integer('sea')->nullable();
                $table->integer('bunker')->nullable();
                $table->integer('othc')->nullable();
                $table->integer('carrier_security_fee')->nullable();
                $table->integer('ems_scc')->nullable();
                $table->integer('destination_land_freight')->nullable();
                $table->integer('document_fee')->nullable();
                $table->integer('destination_thc')->nullable();
                $table->integer('destination_doc_fee')->nullable();
                $table->integer('equipment_maintenance_fee')->nullable();
                $table->integer('cleaning_charge_destination')->nullable();
                $table->integer('customs_doc_fee_destination')->nullable();
                $table->integer('local_supplementary_charge_dest')->nullable();
                $table->integer('cargo_release_fee')->nullable();
                $table->integer('sealing_charge_destination')->nullable();
                $table->integer('destination_tax_import')->nullable();

                $table->integer('overall_freight_rate')->nullable(); // bunker + sea
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropColumn('bunker');
            $table->dropColumn('sea');
        });
    }
};
