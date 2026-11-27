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
        Schema::table('dar_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('dar_requests', 'target_users')) {
                $table->json('target_users')->nullable()->after('target_departments');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dar_requests', function (Blueprint $table) {
            if (Schema::hasColumn('dar_requests', 'target_users')) {
                $table->dropColumn('target_users');
            }
        });
    }
};
