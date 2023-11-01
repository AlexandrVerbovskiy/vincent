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
        Schema::table('sale_orders', function (Blueprint $table) {
            $table->after('port_destination_id',function ($table){
                $table->unsignedBigInteger('port_loading_id')->nullable();
                $table->foreign('port_loading_id')->references('id')
                    ->on('ports')->nullOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_orders', function (Blueprint $table) {
            $table->dropForeign('port_loading_id');
            $table->dropColumn('port_loading_id');
        });
    }
};
