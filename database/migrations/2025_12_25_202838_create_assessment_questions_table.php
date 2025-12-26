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
            Schema::create('assessment_questions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();

        $table->string('type'); // mcq|likert|numeric
        $table->text('prompt');

        $table->boolean('required')->default(true);
        $table->unsignedInteger('order')->default(0);

        $table->json('meta')->nullable(); // likert scale, numeric min/max, etc.

        $table->timestamps();

        $table->index(['assessment_id', 'order']);
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_questions');
    }
};
