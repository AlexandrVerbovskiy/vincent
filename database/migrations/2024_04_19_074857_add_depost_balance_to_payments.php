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
        Schema::table('payments', function (Blueprint $table) {
            $table->smallInteger('deposit');
            $table->smallInteger('next_payment_1')->nullable(0);
            $table->smallInteger('next_payment_2')->nullable(0);
            $table->smallInteger('next_payment_3')->nullable(0);
            $table->smallInteger('next_payment_4')->nullable(0);
            $table->smallInteger('next_payment_5')->nullable(0);
            $table->smallInteger('balance');
            $table->smallInteger('payment_count')->nullable(0);
            $table->string('payment_type',10);
            $table->string('payment_suffix');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('deposit');
            $table->dropColumn('next_payment_1');
            $table->dropColumn('next_payment_2');
            $table->dropColumn('next_payment_3');
            $table->dropColumn('next_payment_4');
            $table->dropColumn('next_payment_5');
            $table->dropColumn('balance');
            $table->dropColumn('payment_count');
            $table->dropColumn('payment_type',10);
            $table->dropColumn('payment_suffix');
        });
    }
};
