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
        Schema::table('shipments', function (Blueprint $table) {
            $table->text('shipper_raw')->nullable()->after('shipper_id');
            $table->text('consignee_raw')->nullable()->after('consignee_id');
            $table->text('notify_party_raw')->nullable()->after('notify_party_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn('shipper_raw');
            $table->dropColumn('consignee_raw');
            $table->dropColumn('notify_party_raw');
        });
    }
};
