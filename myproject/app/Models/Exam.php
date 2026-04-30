<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['title'];

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class);
    }

    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class);
    }
}
