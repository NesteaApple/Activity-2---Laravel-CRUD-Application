<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Tell Laravel it is safe to save data into these columns
    protected $fillable = [
        'student_id', 
        'full_name', 
        'course', 
        'year_level', 
        'email'
    ];
}