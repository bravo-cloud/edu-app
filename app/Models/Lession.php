<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lession extends Model
{
    protected $fillable = [
        'title' ,
        'video' ,
        'course_id' ,
    ];
}
