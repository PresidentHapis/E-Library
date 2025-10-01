<?php

namespace App\Models;

use App\Models\Books;
use App\Models\Member;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'book_id',
        'members_id',
        'loan_date',
        'return_date',
        'status',
    ];

    public function book()
    {
        return $this->belongsTo(Books::class, 'book_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'members_id');
    }
}
