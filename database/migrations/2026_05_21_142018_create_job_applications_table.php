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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('job_title');
            $table->string('location')->nullable();
            $table->string('salary_range')->nullable();
            $table->string('source_link')->nullable();
            $table->text('description')->nullable();
            $table->date('application_date')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status');
            $table->string('job_type')->nullable();
            $table->string('work_mode')->nullable();
            $table->string('priority')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
