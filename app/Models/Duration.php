<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Duration extends Model
{
    protected $fillable = [
        "title",
        "form",
        "to"
    ];
    public function courses(){
        return $this->hasMany(Course::class);
    }
    public function registers(){
        return $this->hasMany(Register::class);
    }
    
}
