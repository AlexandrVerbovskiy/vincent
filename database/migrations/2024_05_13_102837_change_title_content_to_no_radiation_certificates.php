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
        Schema::table('no_radiation_certificates', function (Blueprint $table) {
            $table->dropForeign('no_radiation_certificates_title_id_foreign');
            $table->dropForeign('no_radiation_certificates_content_id_foreign');
            $table->dropColumn('title_id', 'title');
            $table->dropColumn('content_id', 'content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('no_radiation_certificates', function (Blueprint $table) {
            //
        });
    }
};
