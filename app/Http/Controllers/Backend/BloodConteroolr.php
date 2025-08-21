<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\BloodRequest;

use App\Models\blood;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BloodConteroolr extends backendController
{
    public function __construct(blood $model)
    {
        parent::__construct($model);
    }
    public function store(BloodRequest $request){
        $this->model->Create([
            "name"=>$request['name']
        ]);
        return back();

    }
    public function update(BloodRequest $request,$id){

        $this->model::where("id",$id)->update([
            "name"=>$request['name']
        ]);
        return back();
    }
}
