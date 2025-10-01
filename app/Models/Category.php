<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['title'];

    /**
     * Get the books associated with the category.
     */
    public function books() :HasMany
    {
        return $this->hasMany(Books::class, 'category_id');
    }
}
