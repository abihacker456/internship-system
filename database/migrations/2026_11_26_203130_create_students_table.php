<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('student_no', 20)->unique();
            $table->string('department', 100);
            $table->decimal('gpa', 3, 2)->nullable();
            $table->string('preferred_location', 100)->nullable();
            $table->date('available_from')->nullable();
            $table->string('cv_path')->nullable();
            $table->timestamps();

            $table->index('student_no');
            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};