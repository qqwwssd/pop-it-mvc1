<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discipline extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'name'
    ];

    // Связь с группами через промежуточную таблицу
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_disciplines', 'discipline_id', 'group_id')
            ->withPivot('course', 'semester');
    }

    // Связь с успеваемостью студентов
    public function studentPerformance()
    {
        return $this->hasMany(StudentPerformance::class, 'discipline_id');
    }
}

