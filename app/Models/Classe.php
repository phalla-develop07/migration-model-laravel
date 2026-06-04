<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $table = 'classes';   // important

    protected $fillable = ['name', 'description'];

    public function teacherClassSubjects()
    {
        return $this->hasMany(TeacherClassSubject::class);
    }

    public function studentClasses()
    {
        return $this->hasMany(StudentClass::class);
    }
}
