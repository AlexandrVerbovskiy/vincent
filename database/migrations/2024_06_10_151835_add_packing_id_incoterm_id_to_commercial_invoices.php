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
        Schema::table('commercial_invoices', function (Blueprint $table) {
            $table->unsignedBigInteger('incoterm_id')->nullable();
            $table->foreign('incoterm_id')->references('id')
                ->on('incoterms')->nullOnDelete();

            $table->unsignedBigInteger('packing_id')->nullable();
            $table->foreign('packing_id')->references('id')
                ->on('packings')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commercial_invoices', function (Blueprint $table) {
            $table->dropForeign('commercial_invoices_incoterm_id_foreign');
            $table->dropForeign('commercial_invoices_packing_id_foreign');
            $table->dropColumn('incoterm_id');
            $table->dropColumn('packing_id');
        });
    }
};
