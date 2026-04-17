<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Returns extends Model
{
     protected $fillable = [
        'loan_detail_id',
        'charged',
        'amount'
    ];

    public function loanDetail()
    {
        return $this->belongsTo(LoanDetail::class);
    }
}
