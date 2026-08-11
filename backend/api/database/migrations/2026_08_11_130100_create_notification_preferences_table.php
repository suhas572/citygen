<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('nearby_hazards')->default(true);
            $table->boolean('report_updates')->default(true);
            $table->boolean('verification_requests')->default(true);
            $table->boolean('comments')->default(true);
            $table->boolean('resolution')->default(true);
            $table->boolean('navigation_hazards')->default(true);
            $table->boolean('badges')->default(true);
            $table->boolean('challenges')->default(true);
            $table->boolean('government_updates')->default(true);
            $table->boolean('system_announcements')->default(true);
            $table->boolean('push_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
