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
        Schema::table('organizations', function (Blueprint $table) {
        $table->string('industry')->nullable()->after('billing_email');
        $table->string('company_size')->nullable()->after('industry');
        $table->string('country')->nullable()->after('company_size');
        $table->string('phone')->nullable()->after('country');
        $table->string('hiring_volume')->nullable()->after('phone');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
        $table->dropColumn(['industry','company_size','country','phone','hiring_volume']);
    });

    }
};
