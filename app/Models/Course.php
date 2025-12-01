<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name' , 'desc' , 'img' , 'price' , 'teacher_id' , 'sub_id'
    ];

    public function teacher(){
        return $this->belongsTo(Teacher::class) ;
    }

}
