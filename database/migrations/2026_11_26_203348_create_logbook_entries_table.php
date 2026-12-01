<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbook_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('week_no');
            $table->text('activities');
            $table->text('supervisor_comment')->nullable();
            $table->timestamps();

            $table->unique(['placement_id', 'week_no']);
            $table->index('placement_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbook_entries');
    }
};