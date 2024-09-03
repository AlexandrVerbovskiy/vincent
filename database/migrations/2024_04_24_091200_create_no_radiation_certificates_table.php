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
        Schema::create('no_radiation_certificates', function (Blueprint $table) {
            $table->id();

            //  document header
            $table->unsignedBigInteger('document_title_id')->nullable();
            $table->foreign('document_title_id')->references('id')
                ->on('document_titles')->nullOnDelete();

            // date
            $table->date('date');

            // type
            $table->string('type');

            //  title
            $table->unsignedBigInteger('title_id')->nullable();
            $table->foreign('title_id')->references('id')
                ->on('no_radiation_certificate_titles')->nullOnDelete();

            //  contents
            $table->unsignedBigInteger('content_id')->nullable();
            $table->foreign('content_id')->references('id')
                ->on('no_radiation_certificate_contents')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('no_radiation_certificates');
    }
};
