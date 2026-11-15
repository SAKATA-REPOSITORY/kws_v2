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
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->string('status')->default('approved')->after('sort_order');
            $table->string('submitted_by')->nullable()->after('status');
            $table->string('submitter_phone')->nullable()->after('submitted_by');
            $table->string('submitter_lineage')->nullable()->after('submitter_phone');
            $table->text('rejection_reason')->nullable()->after('submitter_lineage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'submitted_by',
                'submitter_phone',
                'submitter_lineage',
                'rejection_reason',
            ]);
        });
    }
};
