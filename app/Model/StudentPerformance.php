<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPerformance extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $table = 'student_performance';
    
    protected $fillable = [
        'student_id',
        'discipline_id',
        'hours',
        'control_type',
        'grade'
    ];

    // Связь со студентом
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Связь с дисциплиной
    public function discipline()
    {
        return $this->belongsTo(Discipline::class, 'discipline_id');
    }
}

