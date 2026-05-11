<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'course_id',
        'name',
        'code'
    ];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function tutors(){
        return $this->belongsToMany(User::class, 'tutor_units');
    }

}
