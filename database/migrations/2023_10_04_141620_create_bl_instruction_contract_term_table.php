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
        Schema::create('bl_instruction_contract_term', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bl_instruction_id');
            $table->unsignedBigInteger('contract_term_id');

            $table->timestamps();

            $table->foreign('bl_instruction_id')->references('id')->on('bl_instructions')->onDelete('cascade');
            $table->foreign('contract_term_id')->references('id')->on('contract_terms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bl_instruction_contract_term');
    }
};
