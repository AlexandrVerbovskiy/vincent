<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropColumn('load_port_code');
            $table->dropColumn('load_port_name');
            $table->dropColumn('transshipment_port_code');
            $table->dropColumn('transshipment_port_name');
            $table->dropColumn('destination_port_code');
            $table->dropColumn('destination_port_name');

            $table->after('origin_country', function ($table) {
                $table->unsignedBigInteger('load_port_id')->nullable();
                $table->foreign('load_port_id')->references('id')->on('ports')->nullOnDelete();

                $table->unsignedBigInteger('transshipment_port_id')->nullable();
                $table->foreign('transshipment_port_id')->references('id')->on('ports')->nullOnDelete();

                $table->unsignedBigInteger('destination_port_id')->nullable();
                $table->foreign('destination_port_id')->references('id')->on('ports')->nullOnDelete();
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
