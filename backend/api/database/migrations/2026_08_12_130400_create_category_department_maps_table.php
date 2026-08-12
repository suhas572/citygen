<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_department_maps', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('report_category_id')->constrained('report_categories')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('municipality_id')->nullable()->constrained('municipalities')->nullOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->timestamps();

            $table->unique(['report_category_id', 'department_id', 'municipality_id'], 'category_department_maps_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_department_maps');
    }
};
