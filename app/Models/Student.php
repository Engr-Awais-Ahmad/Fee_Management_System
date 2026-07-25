<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Student extends Model {
    protected $primaryKey = 'Student_id';
    protected $fillable = ['Roll_no', 'Name', 'Gender', 'Phone', 'Address', 'Class_id', 'Section_id', 'Scholarship_id'];
    public function scholarship() { return $this->belongsTo(Scholarship::class, 'Scholarship_id'); }
}