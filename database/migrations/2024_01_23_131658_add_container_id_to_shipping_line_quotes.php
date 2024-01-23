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
            $table->dropColumn('container_size');
            $table->dropColumn('container_type');

            $table->after('commodity',function ($table){
                $table->unsignedBigInteger('container_id')->nullable();
                $table->foreign('container_id')->references('id')->on('containers')->nullOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_line_quotes', function (Blueprint $table) {
            $table->dropForeign('container_id');
            $table->dropColumn('container_id');

            $table->string('container_size')->nullable();
            $table->string('container_type')->nullable();
        });
    }
};
