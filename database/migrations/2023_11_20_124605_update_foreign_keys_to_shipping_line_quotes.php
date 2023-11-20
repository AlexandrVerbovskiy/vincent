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
            $table->dropColumn('amount');
            $table->dropColumn('sea');
            $table->dropColumn('bunker');
            $table->dropColumn('othc');
            $table->dropColumn('carrier_security_fee');
            $table->dropColumn('ems_scc');
            $table->dropColumn('destination_land_freight');
            $table->dropColumn('document_fee');
            $table->dropColumn('destination_thc');
            $table->dropColumn('destination_doc_fee');
            $table->dropColumn('equipment_maintenance_fee');
            $table->dropColumn('cleaning_charge_destination');
            $table->dropColumn('customs_doc_fee_destination');
            $table->dropColumn('local_supplementary_charge_dest');
            $table->dropColumn('cargo_release_fee');
            $table->dropColumn('sealing_charge_destination');
            $table->dropColumn('tax_import');

            $table->after('currency_id',function ($table){
                $table->unsignedBigInteger('sea_id')->nullable();
                $table->foreign('sea_id')->references('id')->on('seas')->nullOnDelete();

                $table->unsignedBigInteger('bunker_id')->nullable();
                $table->foreign('bunker_id')->references('id')->on('bunkers')->nullOnDelete();

                $table->unsignedBigInteger('othc_id')->nullable();
                $table->foreign('othc_id')->references('id')->on('othcs')->nullOnDelete();

                $table->unsignedBigInteger('carrier_security_fee_id')->nullable();
                $table->foreign('carrier_security_fee_id')->references('id')->on('carrier_security_fees')->nullOnDelete();

                $table->unsignedBigInteger('ems_scc_id')->nullable();
                $table->foreign('ems_scc_id')->references('id')->on('ems_sccs')->nullOnDelete();

                $table->unsignedBigInteger('destination_land_freight_id')->nullable();
                $table->foreign('destination_land_freight_id')->references('id')->on('destination_land_freights')->nullOnDelete();

                $table->unsignedBigInteger('document_fee_id')->nullable();
                $table->foreign('document_fee_id')->references('id')->on('document_fees')->nullOnDelete();

                $table->unsignedBigInteger('destination_thc_id')->nullable();
                $table->foreign('destination_thc_id')->references('id')->on('destination_thcs')->nullOnDelete();

                $table->unsignedBigInteger('destination_doc_fee_id')->nullable();
                $table->foreign('destination_doc_fee_id')->references('id')->on('destination_doc_fees')->nullOnDelete();

                $table->unsignedBigInteger('equipment_maintenance_fee_id')->nullable();
                $table->foreign('equipment_maintenance_fee_id')->references('id')->on('equipment_maintenance_fees')->nullOnDelete();

                $table->unsignedBigInteger('cleaning_charge_destination_id')->nullable();
                $table->foreign('cleaning_charge_destination_id')->references('id')->on('cleaning_charge_destinations')->nullOnDelete();

                $table->unsignedBigInteger('customs_doc_fee_destination_id')->nullable();
                $table->foreign('customs_doc_fee_destination_id')->references('id')->on('customs_doc_fee_destinations')->nullOnDelete();

                $table->unsignedBigInteger('local_supplementary_charge_dest_id')->nullable();
                $table->foreign('local_supplementary_charge_dest_id')->references('id')->on('local_supplementary_charge_dests')->nullOnDelete();

                $table->unsignedBigInteger('cargo_release_fee_id')->nullable();
                $table->foreign('cargo_release_fee_id')->references('id')->on('cargo_release_fees')->nullOnDelete();

                $table->unsignedBigInteger('sealing_charge_destination_id')->nullable();
                $table->foreign('sealing_charge_destination_id')->references('id')->on('sealing_charge_destinations')->nullOnDelete();

                $table->unsignedBigInteger('tax_import_id')->nullable();
                $table->foreign('tax_import_id')->references('id')->on('tax_imports')->nullOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            //
        });
    }
};
