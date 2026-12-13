<?php

use App\Models\Todo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const ADJECTIVES = ['Quick', 'Urgent', 'Weekly', 'Daily', 'Small', 'Big', 'Late', 'Early', 'Easy', 'Hard'];

    private const NOUNS = [
        'report', 'invoice', 'meeting', 'review', 'backup', 'deploy', 'email', 'call', 'budget', 'design',
        'test', 'release', 'update', 'cleanup', 'refactor', 'audit', 'plan', 'demo', 'fix', 'launch',
    ];

    /**
     * Every runtime seeds the same todos: "<adjective> <noun> <id>", where adjective = (id * 7) % 10
     * and noun = (id * 13) % 20, and every third one is done. Searching one noun finds 500 of them.
     */
    public function up(): void
    {
        $at = "'2026-12-13 00:00:00'";

        for ($start = 1; $start <= Todo::SEED_COUNT; $start += 1000) {
            $values = [];
            for ($id = $start; $id < $start + 1000 && $id <= Todo::SEED_COUNT; $id++) {
                $title = self::ADJECTIVES[$id * 7 % 10].' '.self::NOUNS[$id * 13 % 20].' '.$id;
                $values[] = "({$id},'{$title}',".($id % 3 === 0 ? $at : 'null').",{$at},{$at})";
            }

            DB::statement('insert into todos (id, title, completed_at, created_at, updated_at) values '.implode(',', $values));
        }
    }

    public function down(): void
    {
        DB::table('todos')->where('id', '<=', Todo::SEED_COUNT)->delete();
    }
};
