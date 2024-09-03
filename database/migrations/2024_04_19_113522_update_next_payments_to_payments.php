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
            $table->smallInteger('next_payment_1')->nullable()->change();
            $table->smallInteger('next_payment_2')->nullable()->change();
            $table->smallInteger('next_payment_3')->nullable()->change();
            $table->smallInteger('next_payment_4')->nullable()->change();
            $table->smallInteger('next_payment_5')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->smallInteger('next_payment_1')->change();
            $table->smallInteger('next_payment_2')->change();
            $table->smallInteger('next_payment_3')->change();
            $table->smallInteger('next_payment_4')->change();
            $table->smallInteger('next_payment_5')->change();
        });
    }
};
