<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('conditions', 'name')) {
            Schema::table('conditions', function (Blueprint $table) {
                $table->string('name')->after('id');
            });
        }

        // 'name' on locations is a computed accessor — no DB column needed
    }

    public function down(): void
    {
        if (Schema::hasColumn('conditions', 'name')) {
            Schema::table('conditions', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }
};