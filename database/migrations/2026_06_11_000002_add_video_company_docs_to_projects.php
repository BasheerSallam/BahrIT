<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('video_url')->nullable()->after('cover_image');
            $table->json('company_name')->nullable()->after('video_url');
            $table->string('company_logo')->nullable()->after('company_name');
            $table->string('company_website')->nullable()->after('company_logo');
            $table->json('documents')->nullable()->after('company_website');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['video_url', 'company_name', 'company_logo', 'company_website', 'documents']);
        });
    }
};
