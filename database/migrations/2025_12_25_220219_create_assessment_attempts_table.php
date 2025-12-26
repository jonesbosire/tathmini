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
            Schema::create('assessment_attempts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();

        $table->string('candidate_name')->nullable();
        $table->string('candidate_email')->nullable();

        $table->timestamp('started_at')->nullable();
        $table->timestamp('submitted_at')->nullable();

        $table->string('status')->default('in_progress'); // in_progress|submitted

        $table->timestamps();

        $table->index(['assessment_id', 'status']);
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_attempts');
    }
};
