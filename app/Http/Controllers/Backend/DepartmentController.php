<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Http\Requests\DepartmentUpdate;
use App\Models\Admin;
use App\Models\City;
use App\Models\Department;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Hash;
use Illuminate\Routing\Route;

class DepartmentController extends backendController
{
    public function __construct(Department $model)
    {
        parent::__construct($model);
    }
    public function append()
    {
        $array=[
            "governorates"=>Governorate::get(),
            'cities'=>[]
        ];
        if(request()->route()->parameter('department')) {
            $governorate_id = $this->model->find(
                decrypt(request()->route()->parameter('department')));

            $array['cities']=City::where("governorate_id",$governorate_id['governorate_id'])->get();

        }
        return $array;
    }

    public function store(DepartmentRequest $request){

        $row=Department::create([
            "name"=>$request['name'],
      "lat"=>$request['lat'],
        "lng"=>$request['lng'],
      "governorate_id"=>$request['governorate_id'],
        "city_id"=>$request['city_id']
        ]);
        $image=0;
        if($request->hasFile("image")){
            $image=$this->save_img($request['image'],"profile");
        }
        Admin::create([
            "name"=>$request['employ_name'],
            "email"=>$request['email'],
            "user_name"=>$request['user_name'],
            "phone"=>$request['phone'],
            "password"=>Hash::make($request['password']),
            "image"=>$image,
            "role_id"=>1,
            "department_id"=>$row['id']
        ]);
        return back();

    }
    public function update(DepartmentUpdate $request,$id){
        $row=Department::find($id);
        $row->update([
            "name"=>$request['name'],
            "lat"=>$request['lat'],
            "lng"=>$request['lng'],
            "governorate_id"=>$request['governorate_id'],
            "city_id"=>$request['city_id']
        ]);
        $admin=Admin::where("department_id",$id)->first();
        $image=$admin['image'];
        if($request->hasFile('image')){
            $image=$this->save_img($request['image'],"profile");
        }
        $password=$admin['password'];
        if(!empty($request['password'])){
            $password=Hash::make($request['password']);
        }
        $admin->update([
            "name"=>$request['employ_name'],
            "email"=>$request['email'],
            "user_name"=>$request['user_name'],
            "phone"=>$request['phone'],
            "password"=>$password,
            "image"=>$image,
        ]);
        return back();
    }
    public function get_city(Request $request){
        $rows=City::where("governorate_id",$request['governorate_id'])->get();
        return $rows;
    }

}
