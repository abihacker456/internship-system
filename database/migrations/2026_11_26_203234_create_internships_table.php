<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('description');
            $table->string('department', 100);
            $table->string('location', 100);
            $table->unsignedSmallInteger('slots')->default(1);
            $table->date('start_date');
            $table->date('deadline');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();

            $table->index(['status', 'deadline']);
            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};