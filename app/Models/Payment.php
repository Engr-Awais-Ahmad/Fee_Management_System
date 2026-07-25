<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Explicitly define your custom Primary Key column [cite: 157]
    protected $primaryKey = 'Payment_id';

    protected $fillable = [
        'Payment_date',
        'Amount_paid',
        'Payment_method',
        'Receipt_no',
        'Student_fee_id'
    ];

    // Relationships
    public function studentFee()
    {
        return $this->belongsTo(StudentFee::class, 'Student_fee_id');
    }
}