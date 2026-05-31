<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {

            // Add category_id if it doesn't exist
            if (!Schema::hasColumn('assets', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('asset_name');
                $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
            }

            // Add condition_id if it doesn't exist
            if (!Schema::hasColumn('assets', 'condition_id')) {
                $table->unsignedBigInteger('condition_id')->nullable()->after('quantity');
                $table->foreign('condition_id')->references('id')->on('conditions')->nullOnDelete();
            }

            // Add location_id if it doesn't exist
            if (!Schema::hasColumn('assets', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('condition_id');
                $table->foreign('location_id')->references('id')->on('locations')->nullOnDelete();
            }

            // Drop old string columns if they still exist
            if (Schema::hasColumn('assets', 'condition')) {
                $table->dropColumn('condition');
            }

            if (Schema::hasColumn('assets', 'location')) {
                $table->dropColumn('location');
            }

            if (Schema::hasColumn('assets', 'category')) {
                $table->dropColumn('category');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['condition_id']);
            $table->dropForeign(['location_id']);
            $table->dropColumn(['category_id', 'condition_id', 'location_id']);
        });
    }
};