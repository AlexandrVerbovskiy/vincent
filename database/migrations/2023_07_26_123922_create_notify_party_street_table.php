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
        Schema::create('notify_parti_street', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notify_parti_id');
            $table->unsignedBigInteger('street_id');
            $table->foreign('notify_parti_id')->references('id')->on('notify_parties')->onDelete('cascade');
            $table->foreign('street_id')->references('id')->on('streets')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notify_parti_street');
    }
};
