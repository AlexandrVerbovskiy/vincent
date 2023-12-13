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
        Schema::create('notify_parties', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');

            $table->foreignId('city_id')->constrained('cities');
            $table->foreignId('country_id')->constrained('countries');

            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('sales_term')->nullable();

            $table->text('other_information')->nullable();
            $table->text('internal_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notify_parties');
    }
};
