<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CampCategory extends Model
{
    protected $fillable = ['name', 'description'];

    public function healthCamps(): HasMany
    {
        return $this->hasMany(HealthCamp::class, 'category_id');
    }
}
