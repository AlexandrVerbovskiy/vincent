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
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropForeign('shipping_lines_rate_information_id_foreign');
            $table->dropColumn('rate_information_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            //
        });
    }
};
