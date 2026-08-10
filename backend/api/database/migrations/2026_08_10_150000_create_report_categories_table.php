<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_categories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon_key');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->boolean('requires_media')->default(false);
            $table->string('default_severity')->default('medium');
            $table->json('allowed_severities');
            $table->text('description')->nullable();
            $table->unsignedInteger('lifetime_hours')->nullable();
            $table->unsignedInteger('verification_interval_hours')->nullable();
            $table->string('navigation_impact')->default('medium');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_enabled', 'sort_order']);
            $table->index('archived_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_categories');
    }
};
