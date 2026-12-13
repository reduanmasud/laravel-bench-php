<?php

namespace App\Models;

use Database\Factories\TodoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'completed_at'])]
class Todo extends Model
{
    /** @use HasFactory<TodoFactory> */
    use HasFactory;

    /** The todos every runtime seeds, so search has rows to look through. */
    public const SEED_COUNT = 10000;

    /** The most todos the list shows: the newest ones, or the newest that match a search. */
    public const PAGE_SIZE = 50;

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }
}
