<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['loan_id', 'book_id', 'is_return'])]
class LoanDetail extends Model
{
    use HasFactory;

    protected $casts = [
        'is_return' => 'boolean',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function loanReturn(): HasOne
    {
        return $this->hasOne(LoanReturn::class, 'loan_detail_id');
    }
}
