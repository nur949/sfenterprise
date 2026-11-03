<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('body')->nullable();
            $table->string('attachment')->nullable();
            $table->string('attachment_name', 150)->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'is_pinned', 'published_at']);
        });

        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->string('department', 100)->nullable();
            $table->string('location', 120);
            $table->string('employment_type', 20);
            $table->unsignedSmallInteger('vacancies')->nullable();
            $table->string('salary', 100)->nullable();
            $table->string('experience', 100)->nullable();
            $table->date('deadline')->nullable();
            $table->text('summary')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'deadline']);
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_post_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20);
            $table->string('position', 150);
            $table->string('name', 120);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('address')->nullable();
            $table->string('education', 40)->nullable();
            $table->string('institution', 150)->nullable();
            $table->unsignedTinyInteger('experience_years')->nullable();
            $table->string('current_company', 150)->nullable();
            $table->string('expected_salary', 60)->nullable();
            $table->text('message')->nullable();
            // Private disk path, served only to admins.
            $table->string('cv_path');
            $table->string('cv_name', 150);
            $table->string('status', 20)->default('new');
            $table->timestamp('mailed_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_posts');
        Schema::dropIfExists('notices');
    }
};
