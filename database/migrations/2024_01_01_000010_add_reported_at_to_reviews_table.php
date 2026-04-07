<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->text('report_reason')->nullable()->after('helpful_count');
            $table->timestamp('reported_at')->nullable()->after('report_reason');
            $table->text('admin_notes')->nullable()->after('reported_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['report_reason', 'reported_at', 'admin_notes']);
        });
    }
};
