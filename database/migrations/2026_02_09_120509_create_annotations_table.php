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
        Schema::create('annotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // The researcher
            // $table->foreignId('study_id')->constrained();
            $table->foreignId('pdf_id')->constrained()->cascadeOnDelete();
            $table->integer('page_number');
            $table->json('coordinates'); // Stores [[x1, y1, x2, y2],...]
            $table->text('selected_text'); // The actual snippet of text
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annotations');
    }
};
