<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'student_id', 
    'tutor_id', 
    'unit_id',
    'session_length',
    'scheduled_at',
    'status'
    ];

    public function tutor(){
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function student(){
        return $this->belongsTo(User::class, 'student_id');
    }

    public function unit(){
        return $this->belongsTo(Unit::class);
    }



}
