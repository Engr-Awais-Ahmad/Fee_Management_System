<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    // Point to the correct table name from your schema [cite: 139]
    protected $table = 'classes';
    
    // Explicitly define your custom Primary Key column [cite: 139]
    protected $primaryKey = 'Class_id';

    protected $fillable = ['Class_name'];

    // Relationships
    public function sections()
    {
        return $this->hasMany(Section::class, 'Class_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'Class_id');
    }

    public function feeStructure()
    {
        return $this->hasOne(FeeStructure::class, 'Class_id');
    }
}