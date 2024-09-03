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
        Schema::table('commercial_invoice_estimated_time', function ($table) {
            $table->dropForeign('commercial_invoice_estimated_time_commercial_invoice_id_foreign');
        });

        Schema::dropIfExists('commercial_invoice_estimated_time');
        Schema::dropIfExists('commercial_invoice_payment_term');
        Schema::dropIfExists('commercial_invoices');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
