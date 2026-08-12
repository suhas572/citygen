<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_comments', function (Blueprint $table) {
            $table->string('moderation_state')->default('pending')->after('is_official');
            $table->foreignId('moderated_by_id')->nullable()->after('moderation_state')->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable()->after('moderated_by_id');
            $table->text('moderation_notes')->nullable()->after('moderated_at');

            $table->index('moderation_state');
        });
    }

    public function down(): void
    {
        Schema::table('report_comments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('moderated_by_id');
            $table->dropColumn([
                'moderation_state',
                'moderated_at',
                'moderation_notes',
            ]);
        });
    }
};
