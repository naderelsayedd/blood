<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\ServiceRequest;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ServiceController extends backendController
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }
    public function store(ServiceRequest $request){
        $row=Service::create();
        foreach ($request['name'] as $key=>$name){
            app()->setLocale($key);
            $row->name=$name;

            $row->save();
        }
        return back();

    }
    public function update(ServiceRequest $request, $id){
        $row=$this->model::find($id);
        foreach ($request['name'] as $key=>$name){
            app()->setLocale($key);
            $row->name=$name;

            $row->save();
        }
return back();
    }
}
