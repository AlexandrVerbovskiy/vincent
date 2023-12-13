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
        Schema::create('cleaning_charge_destinations', function (Blueprint $table) {
            $table->id();

            $table->integer('value');
            $table->unsignedBigInteger('charge_unit_id')->nullable();
            $table->foreign('charge_unit_id')->references('id')->on('charge_units')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cleaning_charge_destinations');
    }
};
