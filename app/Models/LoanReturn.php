<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['loan_detail_id', 'charge', 'amount'])]
class LoanReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $casts = [
        'charge' => 'boolean',
        'amount' => 'integer',
    ];

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(LoanDetail::class, 'loan_detail_id');
    }
}
