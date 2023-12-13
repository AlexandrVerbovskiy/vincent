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
        Schema::table('land_transport_quotes', function (Blueprint $table) {
            $table->after('id', function ($table){
                $table->string('quote_number')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('land_transport_quotes', function (Blueprint $table) {
            $table->dropColumn('quote_number');
        });
    }
};
