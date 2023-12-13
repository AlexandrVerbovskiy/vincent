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
        Schema::rename('shipping_lines', 'shipping_line_quotes');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('shipping_line_quotes', 'shipping_lines');
    }
};
