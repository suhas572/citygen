<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_flags', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('key')->unique();
            $table->string('scope')->default('global');
            $table->string('scope_value')->nullable();
            $table->boolean('enabled')->default(false);
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['scope', 'scope_value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_flags');
    }
};
