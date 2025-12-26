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
            Schema::create('assessment_attempt_events', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->foreignId('assessment_attempt_id')->constrained()->cascadeOnDelete();

        $table->string('type'); // blur, visibility_hidden, copy, paste, fullscreen_exit, etc
        $table->json('meta')->nullable();
        $table->timestamp('occurred_at');

        $table->timestamps();

        $table->index(['assessment_attempt_id', 'type']);
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_attempt_events');
    }
};
