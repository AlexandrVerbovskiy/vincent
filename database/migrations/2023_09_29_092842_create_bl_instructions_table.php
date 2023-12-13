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
        Schema::create('bl_instructions', function (Blueprint $table) {
            $table->id();

            $table->string('hs_code')->nullable();
            $table->string('description')->nullable();

            $table->unsignedBigInteger('shipper_id')->nullable();
            $table->foreign('shipper_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('consignee_id')->nullable();
            $table->foreign('consignee_id')->references('id')
                ->on('parties')->nullOnDelete();

            $table->unsignedBigInteger('notify_party_id')->nullable();
            $table->foreign('notify_party_id')->references('id')
                ->on('parties')->nullOnDelete();

            // relation many to many bl_instruction_contract_term

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bl_instructions');
    }
};
