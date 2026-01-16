<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'adminstrative_member_id',
    ];
    
    public function adminstrativeMember(){
        return $this->belongsTo(AdminstrativeMember::class);
    }
}
