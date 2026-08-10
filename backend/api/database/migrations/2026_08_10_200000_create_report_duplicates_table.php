<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_duplicates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('primary_report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('duplicate_report_id')->unique()->constrained('reports')->cascadeOnDelete();
            $table->foreignId('linked_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 32)->default('citizen');
            $table->timestamps();

            $table->index('primary_report_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_duplicates');
    }
};
