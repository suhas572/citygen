<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->index(
                ['visibility', 'status', 'confidence'],
                'reports_discovery_visibility_status_confidence_idx',
            );
            $table->index(
                ['report_category_id', 'created_at', 'status'],
                'reports_category_created_status_idx',
            );
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('reports_discovery_visibility_status_confidence_idx');
            $table->dropIndex('reports_category_created_status_idx');
        });
    }
};
