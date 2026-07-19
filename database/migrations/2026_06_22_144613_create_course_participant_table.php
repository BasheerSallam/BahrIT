<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_participant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('participant_id')->constrained()->onDelete('cascade');
            $table->timestamp('registered_at')->useCurrent();
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            $table->string('completion_status')->default('pending');
            $table->timestamps();

            $table->unique(['course_id', 'participant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_participant');
    }
};
