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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();

            $table->string('template_name')->nullable()->unique();

            //  certificate type
            $table->unsignedBigInteger('certificate_type_id')->nullable();
            $table->foreign('certificate_type_id')->references('id')
                ->on('certificate_types')->nullOnDelete();

            //  document header
            $table->unsignedBigInteger('document_title_id')->nullable();
            $table->foreign('document_title_id')->references('id')
                ->on('document_titles')->nullOnDelete();

            // type
            $table->string('type');

            //title
            $table->string('title');

            //content
            $table->text('content')->nullable();

            //footer
            $table->text('footer')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
