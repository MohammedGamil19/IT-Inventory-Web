<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //  Add the new FK columns (nullable first so existing rows are valid)
        Schema::table('assets', function (Blueprint $table) {
            $table->unsignedBigInteger('condition_id')->nullable()->after('quantity');
            $table->unsignedBigInteger('location_id')->nullable()->after('condition_id');
        });

        //  Migrate existing data
        // Map old condition enum values to the new conditions rows
        $conditionMap = DB::table('conditions')->pluck('id', 'name'); // ['New'=>1, 'Good'=>2, ...]

        $assets = DB::table('assets')->get();
        foreach ($assets as $asset) {
            $conditionId = $conditionMap[$asset->condition] ?? null;
            $locationId  = DB::table('locations')->where('name', $asset->location)->value('id');

            DB::table('assets')->where('id', $asset->id)->update([
                'condition_id' => $conditionId,
                'location_id'  => $locationId,
            ]);
        }

        // Drop old columns & add constraints
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['condition', 'location']);

            $table->foreign('condition_id')->references('id')->on('conditions')->nullOnDelete();
            $table->foreign('location_id')->references('id')->on('locations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['condition_id']);
            $table->dropForeign(['location_id']);
            $table->dropColumn(['condition_id', 'location_id']);

            $table->enum('condition', ['New', 'Good', 'Damaged'])->nullable();
            $table->string('location')->nullable();
        });
    }
};