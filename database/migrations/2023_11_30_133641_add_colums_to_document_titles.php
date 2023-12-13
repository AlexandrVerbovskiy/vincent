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
        Schema::table('document_titles', function (Blueprint $table) {
            $table->string('title')->unique();
            $table->text('template')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_titles', function (Blueprint $table) {
            $table->dropColumn('title');
            $table->dropColumn('template');
        });
    }
};
