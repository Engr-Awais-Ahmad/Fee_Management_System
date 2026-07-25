<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    // Explicitly define your custom Primary Key column [cite: 142]
    protected $primaryKey = 'Section_id';

    protected $fillable = ['Section_name', 'Class_id'];

    // Relationships
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'Class_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'Section_id');
    }
}