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
            $table->dropColumn('shipping_line_code');
            $table->dropColumn('shipping_line_name');
            $table->dropColumn('email');
            $table->dropColumn('phone');
            $table->dropColumn('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->string('shipping_line_code');
            $table->string('shipping_line_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('description')->nullable();
        });
    }
};
