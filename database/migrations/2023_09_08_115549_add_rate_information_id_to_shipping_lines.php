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
        Schema::table('rate_informations', function (Blueprint $table) {
            $table->unsignedBigInteger('rate_information_id')->nullable();
            $table->foreign('rate_information_id')->references('id')->on('rate_informations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_lines', function (Blueprint $table) {
            $table->dropColumn('rate_information_id');
        });
    }
};
