<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $guarded=[];
    use HasFactory;
    public function bloods(){
        return $this->belongsTo(blood::class,"blood_id");
    }
    public function departments(){
        return $this->belongsTo(Department::class,"department_id");
    }
}
