<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\GovernorateRequest;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class GovernorateController extends backendController
{
    public function __construct(Governorate $model)
    {
        parent::__construct($model);
    }
    public function store(GovernorateRequest $request){
        $this->model->Create([
            "name"=>$request['name']
        ]);
        return back();

    }
    public function update(GovernorateRequest $request,$id){

        $this->model::where("id",$id)->update([
            "name"=>$request['name']
        ]);
        return back();
    }
}
