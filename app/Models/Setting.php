<?php

namespace App\Models;

use App\Models\SettingsTags;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $guarded=[];

     public function keywords()
    {
        return $this->hasMany(SettingsTags::class,'setting_id');
    }
}
