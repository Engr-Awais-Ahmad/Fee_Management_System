<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    // Explicitly define your custom Primary Key column [cite: 151]
    protected $primaryKey = 'Fee_structure_id';

    protected $fillable = [
        'Tuition_fee',
        'Exam_fee',
        'Transport_fee',
        'Late_fine',
        'Due_date',
        'Class_id'
    ];

    // Relationships
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'Class_id');
    }

    public function studentFees()
    {
        return $this->hasMany(StudentFee::class, 'Fee_structure_id');
    }
}