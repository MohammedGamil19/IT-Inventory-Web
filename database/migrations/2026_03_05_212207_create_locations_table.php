<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('locations');

        Schema::create('locations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('householder'); // e.g. H1, H2, H3
            $table->string('column');      // e.g. A, B, C 
            $table->string('row');         // e.g. 1, 2, 3 
            $table->timestamps();

            // Prevent duplicate H1-A1 entries
            $table->unique(['householder', 'column', 'row']);
        });

        // Seed default 147 locations (H1-H3, A-G, 1-7)
        $householders = ['H1', 'H2', 'H3'];
        $columns      = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
        $rows         = ['1', '2', '3', '4', '5', '6', '7'];

        $records = [];
        foreach ($householders as $h) {
            foreach ($columns as $col) {
                foreach ($rows as $row) {
                    $records[] = [
                        'householder' => $h,
                        'column'      => $col,
                        'row'         => $row,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ];
                }
            }
        }

        DB::table('locations')->insert($records);
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};