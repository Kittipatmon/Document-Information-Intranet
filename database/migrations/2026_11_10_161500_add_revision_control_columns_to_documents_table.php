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
        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                if (!Schema::hasColumn('documents', 'is_current_version')) {
                    $table->boolean('is_current_version')->default(true)->after('status')->index();
                }
                if (!Schema::hasColumn('documents', 'superseded_by_rev')) {
                    $table->string('superseded_by_rev', 20)->nullable()->after('is_current_version');
                }
                if (!Schema::hasColumn('documents', 'superseded_by_dar')) {
                    $table->string('superseded_by_dar', 50)->nullable()->after('superseded_by_rev');
                }
                if (!Schema::hasColumn('documents', 'obsolete_date')) {
                    $table->string('obsolete_date', 50)->nullable()->after('superseded_by_dar');
                }
                if (!Schema::hasColumn('documents', 'cancellation_reason')) {
                    $table->text('cancellation_reason')->nullable()->after('obsolete_date');
                }
                if (!Schema::hasColumn('documents', 'dar_no')) {
                    $table->string('dar_no', 50)->nullable()->after('cancellation_reason')->index();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                $columns = [
                    'is_current_version',
                    'superseded_by_rev',
                    'superseded_by_dar',
                    'obsolete_date',
                    'cancellation_reason',
                    'dar_no',
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('documents', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};

