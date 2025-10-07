<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();

            // Link with users table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('fname');
            $table->string('lname');
            $table->string('phoneno');
            $table->string('address')->nullable();
            $table->string('email')->unique();
            $table->text('about')->nullable();

            // School
            $table->string('school_name')->nullable();
            $table->string('school_board')->nullable();
            $table->string('school_year')->nullable();
            $table->string('school_marks')->nullable();

            // College
            $table->string('college_name')->nullable();
            $table->string('college_board')->nullable();
            $table->string('college_stream')->nullable();
            $table->string('college_year')->nullable();
            $table->string('college_marks')->nullable();

            // Graduation
            $table->string('grad_university')->nullable();
            $table->string('grad_degree')->nullable();
            $table->string('grad_stream')->nullable();
            $table->string('grad_year')->nullable();
            $table->string('grad_marks')->nullable();

            // JSON fields for multiple values
            $table->json('company')->nullable();
            $table->json('role')->nullable();
            $table->json('duration')->nullable();
            $table->json('description')->nullable();
            $table->json('skills')->nullable();
            $table->json('certificate_name')->nullable();
            $table->json('certificate_org')->nullable();
            $table->json('certificate_year')->nullable();
            $table->json('certificate_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
