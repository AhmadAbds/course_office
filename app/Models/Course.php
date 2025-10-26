<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'category_id',
        'duration_id',
        'teacher_id',
        'title',
        'description',
        'image',
        'price',
        'currency'
    ];
    public function getImageUrlAttribute(){
        if ($this->image) {
            $basePath = 'storage';
            $imagePath = str_replace('public/' , '' , $this->image);
            return url("$basePath/$imagePath");
        }
        return null ;}
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function duration(){
        return $this->belongsTo(Duration::class);
    }
    public function teacher(){
        return $this->belongsTo(Teacher::class);}
    public function cities(){
        return $this->belongsToMany(City::class);
    }
    public function registers(){
        return $this->belongsToMany(Register::class , 'course_register')->withPivot('city_id')->withTimestamps();
    }
}
