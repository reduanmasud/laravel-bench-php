<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class World extends Model
{
    /** The number of rows the worlds seed migration writes. */
    public const COUNT = 10000;

    public $timestamps = false;

    /**
     * @return array{id: int, randomNumber: int}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'randomNumber' => $this->random_number,
        ];
    }
}
