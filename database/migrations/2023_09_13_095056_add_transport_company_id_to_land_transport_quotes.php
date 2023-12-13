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
            $table->dropColumn('transport_company');
            $table->unsignedBigInteger('transport_company_id')->nullable();
            $table->foreign('transport_company_id')->references('id')->on('transport_companies')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('land_transport_quotes', function (Blueprint $table) {
            $table->string('transport_company');
            $table->dropColumn('transport_company_id');
            $table->dropForeign('transport_company_id');
        });
    }
};
