<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('extractions', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('study_id')->constrained();
            $table->foreignId('pdf_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variable_id')->constrained();
            $table->foreignId('annotation_id')->constrained(); // Link to the PDF highlight
            $table->foreignId('user_id')->constrained();
            $table->text('extracted_value'); // The final text bit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extractions');
    }
};
