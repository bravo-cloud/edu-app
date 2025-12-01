<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        "course_id" , "student_id"
    ];


    public function student(){
       return $this->belongsTo(Student::class,"id" , 'student_id');
    }


        public function course(){
       return $this->belongsTo(Course::class,"id" , 'course_id');
    }
}
