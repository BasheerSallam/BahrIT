<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('short_description');
            $table->json('full_description');
            $table->string('image')->nullable();
            $table->json('trainer');
            $table->integer('hours')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('registration_url')->nullable();
            $table->string('workshop_url')->nullable();
            $table->string('status')->default('upcoming');
            $table->json('target_audience')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
