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
            $table->dropColumn('commodity');
            $table->unsignedBigInteger('commodity_id')->nullable();
            $table->foreign('commodity_id')->references('id')->on('commodities')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rate_informations', function (Blueprint $table) {
            $table->string('commodity')->nullable();
        });
    }
};
