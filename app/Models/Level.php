<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $fillable = ['name', 'code', 'order'];

    /** Élèves de ce niveau */
    public function students(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** Challenges ciblant ce niveau */
    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class);
    }
}
