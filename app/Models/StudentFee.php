<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    protected $primaryKey = 'Student_fee_id';

    protected $fillable = [
        'Student_id', 
        'Fee_structure_id', 
        'Total_amount', 
        'Paid_amount', 
        'Remaining_balance', 
        'Accumulated_fine', 
        'Status'
    ];

    // Connects the fee record back to the student profile
    public function student()
    {
        return $this->belongsTo(Student::class, 'Student_id');
    }

    // THIS WAS MISSING: Connects the fee record to its structural class rates
    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class, 'Fee_structure_id');
    }

    // Connects the fee record to any processed collection transactions
    public function payments()
    {
        return $this->hasMany(Payment::class, 'Student_fee_id');
    }
}