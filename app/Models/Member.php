<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'full_name',
        'email',
        'course',
        'year_level',
        'position',
        'status',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}