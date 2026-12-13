<?php

use App\Models\World;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Every runtime seeds the same rows: random_number = (id * 7919) % 10000 + 1.
     */
    public function up(): void
    {
        for ($start = 1; $start <= World::COUNT; $start += 1000) {
            $values = [];
            for ($id = $start; $id < $start + 1000 && $id <= World::COUNT; $id++) {
                $values[] = '('.$id.','.($id * 7919 % 10000 + 1).')';
            }

            DB::statement('insert into worlds (id, random_number) values '.implode(',', $values));
        }
    }

    public function down(): void
    {
        DB::table('worlds')->delete();
    }
};
