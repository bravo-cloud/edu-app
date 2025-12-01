<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;


use Illuminate\Database\Eloquent\Model;

class Teacher extends Authenticatable
{
    protected $fillable = [
        'name' , 'email' , 'password' , 'phone' , 'bio' , 'sub_id' , 'img'
    ];




    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    public function sub(){
        return $this->belongsTo(Sub::class) ;
    }


    public function course(){
        return $this->hasMany(Course::class)  ;
    }

}
