<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Models\City;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CityControoler extends backendController
{
    public function __construct(City $model)
    {
        parent::__construct($model);
    }
    public function append()
    {
        return [

            "governorates"=>Governorate::get()
        ];
    }
     public  function store(CityRequest $request){
        $this->model::create([
            "governorate_id"=>$request['governorate_id'],
            "name"=>$request['name']
        ]);
        return back();
     }
     public function update(CityRequest $request ,$id){
        $this->model::where('id',$id)->update([
            "governorate_id"=>$request['governorate_id'],
            "name"=>$request['name']
        ]);
        return back();
     }
}
