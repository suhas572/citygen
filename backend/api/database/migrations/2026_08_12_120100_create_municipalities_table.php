<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('municipalities', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('gov_organization_id')->constrained('gov_organizations')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('city_name')->nullable();
            $table->string('state_name')->nullable();
            $table->string('country_code', 8)->default('IN');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['gov_organization_id', 'slug']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('municipalities');
    }
};
