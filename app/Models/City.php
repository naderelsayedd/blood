<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable=[ "governorate_id",
        "name"];
    use HasFactory;
    public function governorate(){
         return $this->belongsTo(Governorate::class,"governorate_id");
    }
}
