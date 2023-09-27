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
        Schema::table('land_transport_quote_items', function (Blueprint $table) {
            $table->dropColumn('item_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('land_transport_quote_items', function (Blueprint $table) {
            $table->string('item_number')->nullable();
        });
    }
};
