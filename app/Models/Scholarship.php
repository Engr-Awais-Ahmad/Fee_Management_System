<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    // Explicitly define your custom Primary Key column [cite: 145]
    protected $primaryKey = 'Scholarship_id';

    protected $fillable = ['Scholarship_name', 'Discount_percentage'];

    // Relationships
    public function students()
    {
        return $this->hasMany(Student::class, 'Scholarship_id');
    }
}