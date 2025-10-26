<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    protected $fillable =[
        'first_name' ,
        'last_name' ,
        'phone' ,
        'email' ,
    ];
   /*  public function cities(){
        $this->belongsToMany(City::class , 'course_register')->withPivot('course_id')->withTimestamps();
    } */
    public function courses(){
        $this->belongsToMany(Course::class , 'course_register')->withPivot('city_id')->withTimestamps();
    }
}
