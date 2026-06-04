<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TeacherClassSubject extends Model
{
    protected $fillable = ['teacher_id', 'class_id', 'subject_id'];

    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function classe()  { return $this->belongsTo(Classe::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
}
