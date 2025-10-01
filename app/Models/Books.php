<?php

namespace App\Models;

use App\Models\Loan;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Books extends Model
{

    protected $fillable = [
        'title',
        'author',
        'publicher',
        'category_id', // Foreign key for category
        'year',
        'stok',
        'description',
        'cover_image',
        'price',
        'language',
        'isbn', // Added ISBN field
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'book_id');
    }
    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
