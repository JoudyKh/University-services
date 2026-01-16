<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'email',
        'number',
        'phone',
        'status',
        'user_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function adminstrativeMember(){
        return $this->hasOne(adminstrativeMember::class);
    }

    public function facultyMember(){
        return $this->hasOne(FacultyMember::class);
    }

    public function reports(){
        return $this->hasMany(Report::class);
    }
}
