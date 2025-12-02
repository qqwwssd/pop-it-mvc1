<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'surname',
        'name',
        'patronymic',
        'gender',
        'birthdate',
        'address',
        'group_id'
    ];

    // Связь с группой
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    // Связь с успеваемостью
    public function performance()
    {
        return $this->hasMany(StudentPerformance::class, 'student_id');
    }

    // Получить полное ФИО
    public function getFullNameAttribute()
    {
        return "{$this->surname} {$this->name} {$this->patronymic}";
    }
}

