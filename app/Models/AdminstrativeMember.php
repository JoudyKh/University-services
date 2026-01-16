<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminstrativeMember extends Model
{
    use HasFactory;

    protected $fillable=[
        'unit',
        'job_title',
        'employee_id'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public function reports(){
        return $this->hasMany(Report::class);
    }
}
