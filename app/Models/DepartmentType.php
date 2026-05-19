<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepartmentType extends Model
{
    protected $fillable = ['name', 'color', 'text_color'];

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
}