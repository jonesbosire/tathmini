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
            Schema::create('assessment_question_options', function (Blueprint $table) {
        $table->id();

        $table->foreignId('assessment_question_id')->constrained()->cascadeOnDelete();

        $table->string('label');
        $table->string('value')->nullable(); // optional
        $table->unsignedInteger('order')->default(0);

        $table->boolean('is_correct')->default(false); // for MCQ scoring later
        $table->integer('weight')->default(0); // for weighted scoring later

        $table->timestamps();

        $table->index(['assessment_question_id', 'order']);
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_question_options');
    }
};
