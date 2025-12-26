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
            Schema::table('assessment_attempts', function (\Illuminate\Database\Schema\Blueprint $table) {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('assessment_attempts', 'expires_at')) {
            $table->timestamp('expires_at')->nullable()->index();
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('assessment_attempts', 'last_seen_at')) {
            $table->timestamp('last_seen_at')->nullable();
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('assessment_attempts', 'risk_score')) {
            $table->unsignedInteger('risk_score')->default(0);
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('assessment_attempts', 'risk_level')) {
            $table->string('risk_level')->default('low'); // low|medium|high
        }
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
            Schema::table('assessment_attempts', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn(['expires_at','last_seen_at','risk_score','risk_level']);
    });

    }
};
