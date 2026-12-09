<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->string('specialty')->nullable();
            $table->string('location')->nullable();
            $table->string('job_type')->nullable();
            $table->string('modality')->nullable();
            $table->text('requirements')->nullable();
            $table->string('status')->default('abierta');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['specialty', 'location', 'job_type', 'modality', 'requirements', 'status']);
        });
    }
};