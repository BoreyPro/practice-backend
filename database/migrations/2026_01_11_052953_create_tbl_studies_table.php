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
        Schema::create('tbl_studies', function (Blueprint $table) {
          $table->id();
          $table->unsignedBigInteger('StuID');
          $table->unsignedBigInteger('SubID');
          $table->float('TotalMidterm')->nullable();
          $table->float('FinalScore')->nullable();
          $table->string('Remark')->nullable();
          $table->timestamps();
              
          $table->foreign('StuID')->references('StuID')->on('tbl_students')->onDelete('cascade');
          $table->foreign('SubID')->references('SubID')->on('tbl_subjects')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_studies');
    }
};
