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
        Schema::create('exporter_street', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exporter_id');
            $table->unsignedBigInteger('street_id');
            $table->foreign('exporter_id')->references('id')->on('exporters')->onDelete('cascade');
            $table->foreign('street_id')->references('id')->on('streets')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exporter_street');
    }
};
