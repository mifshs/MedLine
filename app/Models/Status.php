<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $guarded = [];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function badgeColor(): string
    {
        return match ((int) $this->id) {
            1 => 'blue',
            2 => 'yellow',
            3 => 'green',
            4 => 'red',
            default => 'zinc',
        };
    }
}
