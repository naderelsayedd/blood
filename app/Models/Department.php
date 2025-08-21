<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded=[];
    use HasFactory;
    public function cities(){
        return $this->belongsTo(City::class,"city_id");
    }
    public function governorate(){
        return $this->belongsTo(Governorate::class,"governorate_id");
    }
    public function users(){
        return $this->hasOne(Admin::class,"department_id");
    }
}
