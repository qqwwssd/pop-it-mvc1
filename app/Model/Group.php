<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'name'
    ];

    // Связь с студентами
    public function students()
    {
        return $this->hasMany(Student::class, 'group_id');
    }

    // Связь с дисциплинами через промежуточную таблицу
    public function disciplines()
    {
        return $this->belongsToMany(Discipline::class, 'group_disciplines', 'group_id', 'discipline_id')
            ->withPivot('course', 'semester');
    }
}

